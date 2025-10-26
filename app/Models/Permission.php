<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

//    protected $table = 'permission_ones';

    protected $fillable = [
        'audio_access',
        'camera_access',
        'push_notification',
    ];

    protected $casts = [
        'audio_access' => 'boolean',
        'camera_access' => 'boolean',
        'push_notification' => 'boolean',
    ];
}
