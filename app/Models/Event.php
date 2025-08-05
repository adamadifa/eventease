<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'is_active',
        'capacity',
        'inclusions',
        'addons',
        'terms',
        'duration',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
