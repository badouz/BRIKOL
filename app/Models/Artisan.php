<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artisan extends Model
{
    protected $fillable = [
        'user_id',
        'metier',
        'description',
        'experience',
        'photo',
        'validation_status',
        'verified',
        'average_rating',
        'whatsapp_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function neighborhoods()
    {
        return $this->belongsToMany(Neighborhood::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function availabilities()
    {
        return $this->hasMany(Availability::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function portfolioImages()
    {
        return $this->hasMany(PortfolioImage::class);
    }
}
