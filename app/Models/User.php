<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class)
                    ->withTimestamps();
    }

    // Identitas pengguna untuk JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Custom claims JWT
    public function getJWTCustomClaims(): array
    {
        return [];
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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
}
