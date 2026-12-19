<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REFUSED = 'refused';
    public const STATUS_RESCHEDULED = 'rescheduled';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'client_id',
        'artisan_id',
        'service_id',
        'guest_name',
        'guest_phone',
        'description',
        'neighborhood', // AJOUT
        'address',
        'scheduled_date',
        'scheduled_time',
        'status',
        'history',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'history' => 'array',
        ];
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function artisan()
    {
        return $this->belongsTo(Artisan::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function messages()
    {
        return $this->hasMany(BookingMessage::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
