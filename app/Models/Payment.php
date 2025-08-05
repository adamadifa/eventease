<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'amount',
        'payment_method',
        'payment_date',
        'transaction_id',
        'status',
        'payment_proof',
        'notes'
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
