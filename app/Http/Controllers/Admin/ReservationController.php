<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReservationStoreRequest;
use App\Http\Requests\Admin\ReservationUpdateRequest;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Guide;
use App\Models\JoinedGroupReservation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    /**
     * Display a list of reservations.
     */
    public function index(): View
    {
        $reservations = Reservation::with(['user', 'joinedGroupReservation.guide'])
            ->latest()
            ->paginate(10);

        $users = User::orderBy('lastname')
            ->select(['id', 'firstname', 'lastname', 'email'])
            ->get();

        $guides = Guide::select(['id', 'firstname', 'lastname'])
            ->get();

        return view('panels.admin.reservations.index',
            compact('reservations', 'users', 'guides')
        );
    }

    /**
     * Store a newly created reservation in the system.
     */
    public function store(ReservationStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->has('guide_requested')) {
            if (empty($validated['guide_id'])) {
                $result = $this->findSuitableGroupOrGuide($validated['visit_date'], $validated['group_size']);

                if ($result['error']) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->withErrors([$result['field'] => $result['error']])
                        ->with('openModal', 'addReservationModal');
                }

                $validated['guide_id'] = $result['guide_id'];
                if ($result['message']) {
                    session()->flash('info', $result['message']);
                }
            } else {
                $result = $this->verifyGuideCapacity($validated['visit_date'], $validated['guide_id'], $validated['group_size']);

                if ($result['error']) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->withErrors([$result['field'] => $result['error']])
                        ->with('openModal', 'addReservationModal');
                }
            }
        }

        DB::beginTransaction();

        $reservation = new Reservation();
        $reservation->user_id = $validated['user_id'];
        $reservation->visit_date = $validated['visit_date'];
        $reservation->group_size = $validated['group_size'];
        $reservation->status = $validated['status'];
        $reservation->guide_requested = $request->has('guide_requested');
        $reservation->save();

        if ($reservation->guide_requested && !empty($validated['guide_id'])) {
            $this->handleGuideAssignment($reservation, $validated);
        }

        DB::commit();

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Rezerwacja została utworzona pomyślnie.');
    }

    /**
     * Display reservation details.
     */
    public function show(Reservation $reservation): View
    {
        $reservation->load(['user', 'joinedGroupReservation.guide', 'tickets.ticketType']);

        $users = User::orderBy('lastname')
            ->select(['id', 'firstname', 'lastname', 'email'])
            ->get();

        $guides = Guide::select(['id', 'firstname', 'lastname'])
            ->get();

        return view('panels.admin.reservations.show',
            compact('reservation', 'users', 'guides')
        );
    }

    /**
     * Update an existing reservation in the system.
     */
    public function update(ReservationUpdateRequest $request, Reservation $reservation): RedirectResponse
    {
        $oldGroupReservationId = $reservation->joined_group_reservation_id;
        $oldGuideRequested = $reservation->guide_requested;
        $oldGroupSize = $reservation->group_size;

        $oldGroup = $oldGroupReservationId ? JoinedGroupReservation::find($oldGroupReservationId) : null;

        $validated = $request->validated();

        if ($request->has('guide_requested') && empty($validated['guide_id'])) {
            $result = $this->findSuitableGroupOrGuide($validated['visit_date'], $validated['group_size']);

            if ($result['error']) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([$result['field'] => $result['error']])
                    ->with('openModal', 'editReservationModal');

            }

            $validated['guide_id'] = $result['guide_id'];
            if ($result['message']) {
                session()->flash('info', $result['message']);
            }
        }

        if ($oldGroup && $validated['group_size'] > $oldGroupSize) {
            $additionalSize = $validated['group_size'] - $oldGroupSize;

            if ($oldGroup->capacity < $additionalSize) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([
                        'group_size' => "Brak wystarczającej liczby miejsc w grupie. Dostępne miejsca: {$oldGroup->capacity}."
                    ])->with('openModal', 'editReservationModal');
            }
        } else if (!$oldGroupReservationId && $request->has('guide_requested') && !empty($validated['guide_id'])) {
            $result = $this->verifyGuideCapacity($validated['visit_date'], $validated['guide_id'], $validated['group_size']);

            if ($result['error']) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([$result['field'] => $result['error']])
                    ->with('openModal', 'editReservationModal');
            }
        }

        DB::beginTransaction();

        $reservation->user_id = $validated['user_id'];
        $reservation->visit_date = $validated['visit_date'];
        $reservation->group_size = $validated['group_size'];
        $reservation->status = $validated['status'];
        $reservation->guide_requested = $request->has('guide_requested');

        if (in_array($validated['status'], ['cancelled', 'completed'])) {
            $reservation->guide_requested = false;

            if ($oldGroupReservationId) {
                $this->releaseCapacityInGroup($oldGroupReservationId, $oldGroupSize);
                $reservation->joined_group_reservation_id = null;
            }
        }

        $reservation->save();

        if ($reservation->guide_requested && !empty($validated['guide_id'])) {
            if ($oldGroupReservationId && $oldGroup) {
                if ($oldGroup->guide_id != $validated['guide_id'] ||
                    $oldGroup->visit_date != $validated['visit_date']) {

                    $groupMembersCount = JoinedGroupReservation::where('group_id', $oldGroup->group_id)->count();

                    if ($groupMembersCount > 1) {
                        $this->syncGroupChanges(
                            $oldGroup->group_id,
                            $validated['guide_id'],
                            $validated['visit_date'],
                            $oldGroupSize,
                            $validated['group_size']
                        );
                    } else {
                        $oldGroup->guide_id = $validated['guide_id'];
                        $oldGroup->visit_date = $validated['visit_date'];
                        $oldGroup->save();
                    }
                } else if ($oldGroupSize != $validated['group_size']) {
                    $this->updateGroupCapacity($oldGroupReservationId, $oldGroupSize, $validated['group_size']);
                }
            } else {
                $this->handleGuideAssignment($reservation, $validated);
            }
        } else if ($oldGuideRequested && $oldGroupReservationId) {
            $this->releaseCapacityInGroup($oldGroupReservationId, $oldGroupSize);
            $reservation->joined_group_reservation_id = null;
            $reservation->save();
        }

        if ($oldGroupReservationId && $oldGroupReservationId !== $reservation->joined_group_reservation_id) {
            $this->cleanupEmptyGroup($oldGroupReservationId);
        }

        DB::commit();

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Rezerwacja została zaktualizowana pomyślnie.');
    }

    /**
     * Remove the specified reservation from the system.
     */
    public function destroy(Reservation $reservation): RedirectResponse
    {
        DB::beginTransaction();

        $groupReservationId = $reservation->joined_group_reservation_id;
        $groupSize = $reservation->group_size;

        if ($groupReservationId) {
            $this->releaseCapacityInGroup($groupReservationId, $groupSize);
        }

        $reservation->delete();

        if ($groupReservationId) {
            $this->cleanupEmptyGroup($groupReservationId);
        }

        DB::commit();

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Rezerwacja została usunięta pomyślnie.');
    }

    private function findSuitableGroupOrGuide(string $visitDate, int $groupSize): array
    {
        $existingGroup = JoinedGroupReservation::where('visit_date', $visitDate)
            ->where('capacity', '>=', $groupSize)
            ->orderBy('capacity', 'desc')
            ->first();

        if ($existingGroup) {
            return [
                'guide_id' => $existingGroup->guide_id,
                'message' => 'Rezerwacja została automatycznie przypisana do istniejącej grupy z przewodnikiem.',
                'error' => null,
                'field' => null
            ];
        } else {
            $availableGuides = $this->findAvailableGuides($visitDate);

            if ($availableGuides->isNotEmpty()) {
                return [
                    'guide_id' => $availableGuides->first()->id,
                    'message' => 'Automatycznie przydzielono dostępnego przewodnika.',
                    'error' => null,
                    'field' => null
                ];
            } else {
                return [
                    'guide_id' => null,
                    'message' => null,
                    'error' => 'Brak dostępnych przewodników na wybrany termin. Proszę wybrać inną datę.',
                    'field' => 'guide_id'
                ];
            }
        }
    }

    private function verifyGuideCapacity(string $visitDate, int $guideId, int $groupSize): array
    {
        $existingGroup = JoinedGroupReservation::where('visit_date', $visitDate)
            ->where('guide_id', $guideId)
            ->where('capacity', '>=', $groupSize)
            ->orderBy('capacity', 'desc')
            ->first();

        if (!$existingGroup) {
            $alternativeGroup = JoinedGroupReservation::where('visit_date', $visitDate)
                ->where('guide_id', $guideId)
                ->orderBy('capacity', 'desc')
                ->first();

            if ($alternativeGroup && $alternativeGroup->capacity < $groupSize) {
                return [
                    'error' => "Brak wystarczającej liczby miejsc w istniejącej grupie z przewodnikiem. Dostępne miejsca: {$alternativeGroup->capacity}.",
                    'field' => 'group_size'
                ];
            }
        }

        return ['error' => null, 'field' => null];
    }

    private function handleGuideAssignment(Reservation $reservation, array $validated): void
    {
        $maxCapacity = 20;

        $existingGroup = JoinedGroupReservation::where('visit_date', $validated['visit_date'])
            ->where('guide_id', $validated['guide_id'])
            ->where('capacity', '>=', $validated['group_size'])
            ->orderBy('capacity', 'desc')
            ->first();

        if ($existingGroup) {
            $this->assignToExistingGroup($reservation, $existingGroup, $validated);
            session()->flash('info', 'Rezerwacja została automatycznie przypisana do istniejącej grupy z przewodnikiem.');
        } else {
            $this->createNewGroupWithGuide($reservation, $validated, $maxCapacity);
        }
    }

    private function assignToExistingGroup(Reservation $reservation, JoinedGroupReservation $existingGroup, array $validated): void
    {
        $groupsWithSameId = JoinedGroupReservation::where('group_id', $existingGroup->group_id)
            ->get();

        foreach ($groupsWithSameId as $group) {
            $group->capacity -= $validated['group_size'];
            if ($group->capacity < 0) {
                $group->capacity = 0;
            }
            $group->save();
        }

        $updatedCapacity = $groupsWithSameId->first()->capacity;

        $newGroup = JoinedGroupReservation::create([
            'group_id' => $existingGroup->group_id,
            'guide_id' => $existingGroup->guide_id,
            'reservation_id' => $reservation->id,
            'visit_date' => $validated['visit_date'],
            'capacity' => $updatedCapacity,
        ]);

        $reservation->joined_group_reservation_id = $newGroup->id;
        $reservation->save();
    }

    private function createNewGroupWithGuide(Reservation $reservation, array $validated, int $maxCapacity): void
    {
        $guideId = $validated['guide_id'];

        $newGroup = JoinedGroupReservation::create([
            'group_id' => uniqid(),
            'guide_id' => $guideId,
            'reservation_id' => $reservation->id,
            'visit_date' => $validated['visit_date'],
            'capacity' => $maxCapacity - $validated['group_size']
        ]);

        $reservation->joined_group_reservation_id = $newGroup->id;
        $reservation->save();
    }

    private function releaseCapacityInGroup(?int $groupId, int $groupSize): void
    {
        if (!$groupId) {
            return;
        }

        $groupReservation = JoinedGroupReservation::find($groupId);

        if (!$groupReservation) {
            return;
        }

        $groupsWithSameId = JoinedGroupReservation::where('group_id', $groupReservation->group_id)
            ->get();

        foreach ($groupsWithSameId as $group) {
            $group->capacity += $groupSize;
            $group->save();
        }
    }

    private function updateGroupCapacity(int $groupId, int $oldSize, int $newSize): void
    {
        $groupReservation = JoinedGroupReservation::find($groupId);

        if (!$groupReservation) {
            return;
        }

        $groupsWithSameId = JoinedGroupReservation::where('group_id', $groupReservation->group_id)
            ->get();

        $capacityDiff = $oldSize - $newSize;

        foreach ($groupsWithSameId as $group) {
            $group->capacity += $capacityDiff;
            if ($group->capacity < 0) {
                $group->capacity = 0;
            }
            $group->save();
        }
    }

    private function cleanupEmptyGroup(?int $groupId): void
    {
        if (!$groupId) {
            return;
        }

        $group = JoinedGroupReservation::find($groupId);

        if ($group && JoinedGroupReservation::where('group_id', $group->group_id)->count() <= 1) {
            JoinedGroupReservation::where('group_id', $group->group_id)->delete();
        }
    }

    private function findAvailableGuides(string $date)
    {
        $busyGuideIds = JoinedGroupReservation::where('visit_date', $date)
            ->where('capacity', '<', 5)
            ->pluck('guide_id')
            ->unique();

        $availableGuides = Guide::whereNotIn('id', $busyGuideIds)
            ->orWhereIn('id', function($query) use ($date) {
                $query->select('guide_id')
                    ->from('joined_group_reservations')
                    ->where('visit_date', $date)
                    ->where('capacity', '>=', 5);
            })
            ->get();

        return $availableGuides;
    }

    private function syncGroupChanges(string $groupId, int $newGuideId, string $newVisitDate, int $oldGroupSize, int $newGroupSize): void
    {
        $capacityDiff = $oldGroupSize - $newGroupSize;
        $groupReservations = JoinedGroupReservation::where('group_id', $groupId)->get();

        foreach ($groupReservations as $groupReservation) {
            $groupReservation->guide_id = $newGuideId;
            $groupReservation->visit_date = $newVisitDate;

            if ($groupReservation->reservation_id == request()->route('reservation')->id) {
                $groupReservation->capacity += $capacityDiff;
                if ($groupReservation->capacity < 0) {
                    $groupReservation->capacity = 0;
                }
            }

            $groupReservation->save();

            $relatedReservation = Reservation::find($groupReservation->reservation_id);
            if ($relatedReservation) {
                $relatedReservation->visit_date = $newVisitDate;
                $relatedReservation->save();
            }
        }
    }
}
