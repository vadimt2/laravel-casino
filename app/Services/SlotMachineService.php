<?php

namespace App\Services;

use App\Interfaces\Repositories\GameSessionRepositoryInterface;
use App\Interfaces\Services\SlotMachineServiceInterface;
use App\Models\GameSession;
use App\Utils\Probability;
use Illuminate\Support\Facades\Log;
use App\Enums\SlotSymbol;
use Throwable;

class SlotMachineService implements SlotMachineServiceInterface
{
    public function __construct(private readonly GameSessionRepositoryInterface $repo)
    {
    }

    public function state(): GameSession
    {
        return $this->repo->get();
    }

    public function roll(): GameSession
    {
        $state = $this->repo->get();
        if ($state->credits <= 0) {
            return $state;
        }

        try {
            $roll = $this->generateRoll();
            $isWin = $this->isWinning($roll);

            if ($isWin && $this->shouldCheat($state->credits)) {
                Log::info('Cheating triggered rerolling to favor the house.', [
                    'credits' => $state->credits,
                ]);
                $roll = $this->generateRoll();
                $isWin = $this->isWinning($roll);
            }

            $reward = 0;
            if ($isWin) {
                $reward = $roll[0]->reward();
                $state->credits += $reward;
            } else {
                $state->credits = max(0, $state->credits - 1);
            }

            $state->lastResult = [
                'roll' => array_map(fn(SlotSymbol $s) => $s->value, $roll),
                'isWin' => $isWin,
                'reward' => $reward,
                'credits' => $state->credits,
            ];

            $this->repo->save($state);
            return $state;
        } catch (Throwable $e) {
            Log::error('An error occurred during slot roll.', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function cashOut(): GameSession
    {
        $state = $this->repo->get();

        try {
            $state->bank += $state->credits;
            $state->credits = 0;

            $state->lastResult = [
                'roll' => null,
                'isWin' => false,
                'reward' => 0,
                'credits' => $state->credits,
            ];

            $this->repo->save($state);

            // $this->repo->close();

            return $state;
        } catch (Throwable $e) {
            Log::error('Cash out failed.', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function clearSession(): void
    {
        $this->repo->clearSession();
    }

    private function generateRoll(): array
    {
        $symbols = SlotSymbol::cases();
        return [
            $symbols[array_rand($symbols)],
            $symbols[array_rand($symbols)],
            $symbols[array_rand($symbols)],
        ];
    }

    private function isWinning(array $roll): bool
    {
        return $roll[0] === $roll[1] && $roll[1] === $roll[2];
    }

    private function shouldCheat(int $credits): bool
    {
        if ($credits > 60) {
            return Probability::chance(60);
        }

        if ($credits >= 40) {
            return Probability::chance(30);
        }

        return false;
    }
}