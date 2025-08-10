<?php

namespace App\Repositories;

use App\Interfaces\Repositories\GameSessionRepositoryInterface;
use App\Models\GameSession;

class GameSessionRepository implements GameSessionRepositoryInterface
{
    private const CREDITS = 'slot_machine_credits';
    private const BANK = 'slot_machine_bank';
    private const LAST = 'slot_machine_last_result';

    public function get(): GameSession
    {
        return new GameSession(
            credits: session(self::CREDITS, 10),
            bank: session(self::BANK, 0),
            lastResult: session(self::LAST, null)
        );
    }

    public function save(GameSession $state): void
    {
        session([
            self::CREDITS => $state->credits,
            self::BANK    => $state->bank,
            self::LAST    => $state->lastResult,
        ]);
    }

    public function reset(): GameSession
    {
        $state = new GameSession(10, 0, null);
        $this->save($state);
        return $state;
    }

    public function clearSession(): void
    {
        session()->forget([self::CREDITS, self::BANK, self::LAST]);
    }
}