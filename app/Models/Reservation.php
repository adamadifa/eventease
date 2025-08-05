<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_id',
        'event_id',
        'room_id',
        'reservation_date',
        'arrival_date',
        'departure_date',
        'total_attendance',
        'price_per_pax',
        'total_amount',
        'paid_amount',
        'company',
        'status',
        'is_checked_in',
        'notes'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function created_by()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by_id');
    }

    public function getRemainingBalanceAttribute()
    {
        return $this->total_amount - $this->paid_amount;
    }

    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'reservation_room');
    }
}
