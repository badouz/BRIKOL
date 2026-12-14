<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'client_id',
        'artisan_id',
        'service_id',
        'guest_name',
        'guest_phone',
        'description',
        'address',
        'scheduled_date',
        'scheduled_time',
        'status',
        'history',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'history' => 'array',
    ];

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
