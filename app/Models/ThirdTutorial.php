<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThirdTutorial extends Model
{
    use HasFactory;

    protected $fillable = [
        'video',
        'title',
        'description',
    ];
}
