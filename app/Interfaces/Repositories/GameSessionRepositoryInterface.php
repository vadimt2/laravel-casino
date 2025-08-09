<?php


namespace App\Interfaces\Repositories;

use App\Models\GameSession;

interface GameSessionRepositoryInterface
{
    public function get(): GameSession;
    public function save(GameSession $state): void;
    public function reset(): GameSession;
    public function clearSession(): void;
}