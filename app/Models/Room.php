<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'rooms';
    protected $fillable = ['room_num', 'room_type', 'description', 'price', 'status'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
