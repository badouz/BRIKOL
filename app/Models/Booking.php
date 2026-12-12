<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        "description",
        "client_id",
        "artisan_id",
        "service_id",
        "neighborhood_id",
        "address",
        "scheduled_at",
        "status",

    ] ;
    public function client(){
        return $this->belongsTo(User::class);
    }
    public function artisan(){
        return $this->belongsTo(Artisan::class);
    }
    public function neighborhood(){
        return $this->belongsTo(Neighborhood::class);
    }
    public function review(){
        return $this->hasOne(Review::class);
    }
}
