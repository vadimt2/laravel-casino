<?php

use App\Interfaces\Repositories\GameSessionRepositoryInterface;
use App\Interfaces\Services\SlotMachineServiceInterface;
use App\Models\GameSession;
class SlotMachineService implements SlotMachineServiceInterface
{
    public function __construct(
        private readonly GameSessionRepositoryInterface $sessionRepo
    ) {
    }

    public function createSession(): GameSession
    {
        try {
            return $this->sessionRepo->create();
        } catch (Exception $e) {
            Log::error('Failed to create game session', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function roll(GameSession $session): array
    {
        try {
            $roll = $this->generateRoll();
            $isWin = $this->isWinning($roll);

            if ($isWin && $this->shouldCheat($session->credits)) {
                Log::info('Cheating triggered rerolling to favor the house.', [
                    'credits' => $session->credits,
                ]);

                $roll = $this->generateRoll();
                $isWin = $this->isWinning($roll);
            }

            $reward = 0;

            if ($isWin) {
                $symbol = $roll[0];
                $reward = $symbol->reward();
                $session->credits += $reward;
            } else {
                $session->credits = max(0, $session->credits - 1);
            }

            $this->sessionRepo->update($session);

            return [
                'roll' => array_map(fn($s) => $s->value, $roll),
                'isWin' => $isWin,
                'reward' => $reward,
                'credits' => $session->credits,
            ];
        } catch (Exception $e) {
            Log::error('An error occurred during slot roll.', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function cashOut(GameSession $session): array
    {
        try {
            $session->bank += $session->credits;
            $session->credits = 0;

            $this->sessionRepo->update($session);

            return [
                'bank' => $session->bank
            ];
        } catch (Exception $e) {
            Log::error('Cash out failed.', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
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