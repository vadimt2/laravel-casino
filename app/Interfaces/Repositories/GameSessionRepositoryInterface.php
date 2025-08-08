<?php


namespace App\Interfaces\Repositories;

use App\Models\GameSession;

interface GameSessionRepositoryInterface
{
    public function create(): GameSession;
    public function findByToken(string $token): ?GameSession;
    public function update(GameSession $session): void;
}