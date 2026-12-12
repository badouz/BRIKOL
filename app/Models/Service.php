<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
    "title",
    "description",
    "price",
    "artisan_id",
    ];
    public function artisan(){
        return $this->belongsTo(Artisan::class);
    }
    public function bookings(){
        return $this->hasMany(Booking::class);
    }
}
