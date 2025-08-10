<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    public function __construct(
        public int $credits,
        public int $bank,
        public ?array $lastResult = null,
    ) {}
}
