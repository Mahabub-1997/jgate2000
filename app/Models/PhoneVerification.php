<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhoneVerification extends Model
{
    protected $fillable = ['phone','otp','expires_at','used','phone_verified'];
    protected $dates = ['expires_at'];
}
