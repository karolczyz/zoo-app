<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    use HasFactory;

    protected $fillable = [
        'firstname',
        'lastname',
        'available_from',
        'available_to',
    ];

    public function joinedGroupReservations()
    {
        return $this->hasMany(JoinedGroupReservation::class);
    }


    public static function getAvailableGuide($visitDate)
    {
        $availableGuide = Guide::whereDoesntHave('joinedGroupReservations', function ($query) use ($visitDate) {
            $query->where('visit_date', $visitDate);
        })->pluck('id');

        if ($availableGuide->isEmpty()) {
           throw new \Exception('Nie ma aktualnie dostępnych przewodników.');
        }

        return $availableGuide->random();
    }

}
