<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Neighborhood extends Model
{
    use HasFactory;
    protected $fillable = [ "name","city_id"];
    public function city(){
        return $this->belongsTo(City::class);
    }
    public function artisans(){
        return $this->belongsToMany(Artisan::class);
    }
    public function bookings(){
        return $this->hasMany(Booking::class);
    }
}
