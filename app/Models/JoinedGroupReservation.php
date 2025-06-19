<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JoinedGroupReservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'reservation_id',
        'guide_id',
        'visit_date',
        'capacity',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function guide()
    {
        return $this->belongsTo(Guide::class);
    }

}
