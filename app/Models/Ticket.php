<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'reservation_id',
        'ticket_type_id',
        'firstname',
        'lastname',
        'email',
        'valid_from',
        'valid_until',
        'quantity',
        'price',
        'qr_code',
        'used',
    ];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'used' => 'boolean',
    ];

    protected $dates = [
        'valid_from',
        'valid_until',
        'created_at',
        'updated_at'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function generateQrCode()
    {
        $qrContent = md5($this->id . '-' . time() . '-' . uniqid());
        $this->qr_code = $qrContent;
        $this->save();

        return $qrContent;
    }

    public function getQrCodeUrlAttribute()
    {
        if (!$this->qr_code) {
            return null;
        }

        return 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=' . urlencode($this->qr_code);
    }

    public function isValid()
    {
        $today = now()->startOfDay();
        return !$this->used
            && $today->greaterThanOrEqualTo($this->valid_from)
            && $today->lessThanOrEqualTo($this->valid_until);
    }

    public function markAsUsed()
    {
        $this->used = true;
        $this->save();

        return $this;
    }
}
