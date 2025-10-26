<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStatus extends Model
{
    use HasFactory;

    // Table name (optional, Laravel will assume 'user_statuses')
    protected $table = 'user_statuses';

    // Mass assignable fields
    protected $fillable = [
        'name',
    ];

    /**
     * Relationship: Users with this status
     */
    public function users()
    {
        return $this->hasMany(User::class, 'status_id');
    }
}
