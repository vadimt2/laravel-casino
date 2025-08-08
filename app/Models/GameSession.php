<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    protected $fillable = [
        'session_token',
        'credits',
        'bank',
    ];

    protected $casts = [
        'credits' => 'integer',
        'bank' => 'integer',
    ];
}
