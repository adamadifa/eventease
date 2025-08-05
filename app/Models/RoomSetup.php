<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomSetup extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'setup_type',
        'capacity',
        'notes'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
