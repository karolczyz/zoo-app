<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\TicketType;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'joined_group_reservation_id',
        'visit_date',
        'group_size',
        'guide_requested',
        'status',
        'qr_code',
        'total_price',
        'payment_status',
        'stripe_session_id',
    ];

    protected $casts = [
        'visit_date' => 'datetime',
        'guide_requested' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function joinedGroupReservation()
    {
        return $this->belongsTo(JoinedGroupReservation::class);
    }

    public function getGuideAttribute()
    {
        if ($this->guide_requested && $this->joinedGroupReservation) {
            return $this->joinedGroupReservation->guide;
        }
        return null;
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

    public function calculateTotalPriceFromTickets(array $selectedTickets): float
    {
        $totalPrice = 0;

        foreach ($selectedTickets as $ticket) {
            if ($ticket['quantity'] > 0) {
                $ticketType = TicketType::findOrFail($ticket['type_id']);
                $totalPrice += $ticketType->price * $ticket['quantity'];
            }
        }

        if ($this->guide_requested) {
            $totalPrice += 50.00;
        }

        $this->total_price = $totalPrice;
        $this->save();

        return $totalPrice;
    }

}
