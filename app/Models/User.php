<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_AGENT = 'agent';
    public const ROLE_ARTISAN = 'artisan';
    public const ROLE_CLIENT = 'client';
    public const ROLE_USER = 'user';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'language',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        foreach ($roles as $role) {
            if ($this->role === $role) {
                return true;
            }
            if (in_array($role, [self::ROLE_CLIENT, self::ROLE_USER], true)
                && in_array($this->role, [self::ROLE_CLIENT, self::ROLE_USER], true)) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isAgent(): bool
    {
        return $this->role === self::ROLE_AGENT;
    }

    public function isArtisan(): bool
    {
        return $this->role === self::ROLE_ARTISAN;
    }

    public function isClient(): bool
    {
        return in_array($this->role, [self::ROLE_CLIENT, self::ROLE_USER], true);
    }

    public function artisan()
    {
        return $this->hasOne(Artisan::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(BookingMessage::class, 'sender_id');
    }
}
