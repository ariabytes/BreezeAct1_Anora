<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    protected $fillable = ['booking_id', 'amount_paid', 'payment_method', 'payment_date', 'status'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
