<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'capacity',
        'price_per_hour',
        'image',
        'is_available'
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function setups()
    {
        return $this->hasMany(RoomSetup::class);
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class);
    }

    /**
     * Ruangan-ruangan fisik yang membentuk ruangan gabungan ini.
     */
    public function components()
    {
        return $this->belongsToMany(Room::class, 'room_relations', 'parent_room_id', 'component_room_id');
    }

    /**
     * Ruangan-ruangan gabungan yang mengandung ruangan fisik ini.
     */
    public function parents()
    {
        return $this->belongsToMany(Room::class, 'room_relations', 'component_room_id', 'parent_room_id');
    }

    public function reservationsMany()
    {
        return $this->belongsToMany(Reservation::class, 'reservation_room');
    }
}
