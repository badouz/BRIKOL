<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    protected $fillable = [
        'artisan_id',
        'day',
        'start_time',
        'end_time',
        'is_day_off',
    ];

    protected $casts = [
        'is_day_off' => 'boolean',
    ];

    public function artisan()
    {
        return $this->belongsTo(Artisan::class);
    }
}
