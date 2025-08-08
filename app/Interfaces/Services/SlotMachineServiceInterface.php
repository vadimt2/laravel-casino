<?php

namespace App\Interfaces\Services;

use App\Models\GameSession;

interface SlotMachineServiceInterface
{
    public function createSession(): GameSession;

    public function roll(GameSession $session): array;

    public function cashOut(GameSession $session): array;
}