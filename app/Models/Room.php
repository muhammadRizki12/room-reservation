<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'room_name',
        'capacity',
        'location',
    ];

    public function reservation()
    {
        return $this->hasMany(Reservation::class);
    }
}
