<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\JoinedGroupReservation;
use App\Models\Guide;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Exceptions\ReservationException;
use Carbon\Carbon;

class ReservationService
{
    public function createReservation(array $validatedData): Reservation
    {
        return DB::transaction(function () use ($validatedData) {

            $reservation = Reservation::create([
                'user_id' => Auth::id(),
                'visit_date' => $validatedData['visit_date'],
                'group_size' => $validatedData['group_size'],
                'guide_requested' => $validatedData['guide_requested'] ?? false,
                'status' => 'pending',
            ]);

            if ($validatedData['guide_requested'] ?? false) {
                $this->assignToGuideGroup($reservation, $validatedData);
            }

            return $reservation;
        });
    }

    private function assignToGuideGroup(Reservation $reservation, array $data): void
    {
        $existingGroup = JoinedGroupReservation::where('visit_date', $data['visit_date'])
            ->where('capacity', '>=', $data['group_size'])
            ->first();

        if ($existingGroup) {
            $this->updateExistingGroups($existingGroup, $data['group_size']);

            $updatedCapacity = JoinedGroupReservation::where('group_id', $existingGroup->group_id)
                ->where('visit_date', $data['visit_date'])
                ->first()
                ->capacity ?? 0;

            $newGroup = JoinedGroupReservation::create([
                'group_id' => $existingGroup->group_id,
                'guide_id' => $existingGroup->guide_id,
                'reservation_id' => $reservation->id,
                'visit_date' => $data['visit_date'],
                'capacity' => $updatedCapacity,
            ]);
        } else {
            $availableGuide = Guide::getAvailableGuide($data['visit_date']);

            $newGroup = JoinedGroupReservation::create([
                'group_id' => Str::uuid()->toString(),
                'reservation_id' => $reservation->id,
                'guide_id' => $availableGuide,
                'visit_date' => $data['visit_date'],
                'capacity' => 20 - $data['group_size']
            ]);
        }

        $reservation->update(['joined_group_reservation_id' => $newGroup->id]);
    }

    private function updateExistingGroups(JoinedGroupReservation $existingGroup, int $groupSize): void
    {
        $groupsWithSameId = JoinedGroupReservation::where('group_id', $existingGroup->group_id)
            ->where('visit_date', $existingGroup->visit_date)
            ->get();

        foreach ($groupsWithSameId as $group) {
            $group->capacity = max(0, $group->capacity - $groupSize);
            $group->save();
        }
    }

    public function cancelReservation(Reservation $reservation): bool
    {
        if ($reservation->visit_date <= Carbon::now()->addHours(24)) {
            return false;
        }

        return DB::transaction(function () use ($reservation) {

            $reservation->update([
                'status' => 'cancelled',
                'cancelled_at' => Carbon::now(),
            ]);

            if ($reservation->joinedGroupReservation) {
                $groupReservation = $reservation->joinedGroupReservation;
                $groupReservation->capacity += $reservation->group_size;
                $groupReservation->save();
            }

            return true;
        });
    }
}
