<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;


class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'phone', 'phone_verified',
        'profile_picture', 'bio', 'role_id', 'status_id',
        'is_verified', 'otp_code', 'otp_expires_at',
        'gender', 'date_of_birth', 'language_spoken', 'acting_skills', 'experience_level',
        'total_performances', 'average_rating', 'total_followers', 'total_following'
    ];

    protected $hidden = ['password'];

    public function role()
    {
        return $this->belongsTo(UserRole::class, 'role_id');
    }

    public function status()
    {
        return $this->belongsTo(UserStatus::class, 'status_id');
    }

    // JWTSubject methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

}
