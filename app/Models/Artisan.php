<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Artisan extends Model
{
    
    use HasFactory;
    protected $fillable = [
        "user_id",
        "discription",
        "experience_years",
        "photo",
        "whatsapp_phone",
        "is_verified",
        "status"

    ] ;
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function services(){
        return $this->hasMany(Service::class);
    }
    public function bookings(){
        return $this->hasMany(Booking::class);
    }
    public function categories(){
        return $this->belongsToMany(Category::class);
    }
    public function neighborhoods(){
        return $this->belongsToMany(Neighborhood::class);
    }
}
