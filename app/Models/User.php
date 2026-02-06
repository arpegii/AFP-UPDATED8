<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
        'unit_id',
        'is_admin',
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
            'is_admin' => 'boolean',
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function isAdmin(): bool
    {
        return $this->is_admin == 1;
    }

    public function isUser(): bool
    {
        return $this->is_admin == 0;
    }

    public function hasRole(string $role): bool
    {
        if ($role === 'admin') {
            return $this->is_admin == 1;
        }
        return $this->is_admin == 0;
    }

    /**
     * Determine if the user has verified their email address.
     * Admins bypass email verification.
     *
     * @return bool
     */
    public function hasVerifiedEmail(): bool
    {
        // Skip email verification for admin users
        if ($this->is_admin == 1) {
            return true;
        }

        return !is_null($this->email_verified_at);
    }
}