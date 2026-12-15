<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Artisan extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_REJECTED = 'rejected';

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

    protected function casts(): array
    {
        return [
            'experience' => 'integer',
            'verified' => 'boolean',
            'average_rating' => 'float',
        ];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('validation_status', self::STATUS_APPROVED);
    }

    public function isApproved(): bool
    {
        return $this->validation_status === self::STATUS_APPROVED;
    }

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
        return $this->hasManyThrough(Review::class, Booking::class);
    }

    public function portfolioImages()
    {
        return $this->hasMany(PortfolioImage::class);
    }
}
