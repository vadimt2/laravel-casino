<?php

namespace App\Interfaces\Services;

use App\Models\GameSession;

interface SlotMachineServiceInterface
{
    public function state(): GameSession;
    public function roll(): GameSession;
    public function cashOut(): GameSession;
    public function clearSession(): void;
}