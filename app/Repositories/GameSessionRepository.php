<?php

namespace App\Repositories;

use App\Interfaces\Repositories\GameSessionRepositoryInterface;
use App\Models\GameSession;
use Illuminate\Support\Str;

class GameSessionRepository implements GameSessionRepositoryInterface
{
    public function create(): GameSession
    {
        return GameSession::create([
            'session_token' => Str::uuid()->toString(),
            'credits' => 10,
            'bank' => 0,
        ]);
    }

    public function findByToken(string $token): ?GameSession
    {
        return GameSession::where('session_token', $token)->first();
    }

    public function update(GameSession $session): void
    {
        $session->save();
    }
}