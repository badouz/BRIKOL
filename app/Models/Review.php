<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public const MODERATION_PUBLISHED = 'published';
    public const MODERATION_REPORTED = 'reported';
    public const MODERATION_HIDDEN = 'hidden';

    protected $fillable = [
        'booking_id',
        'rating',
        'comment',
        'moderation_status',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('moderation_status', self::MODERATION_PUBLISHED);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
