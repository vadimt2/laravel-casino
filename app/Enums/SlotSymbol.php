<?php

namespace App\Enums;

enum SlotSymbol: string
{
    case CHERRY = 'cherry';
    case LEMON = 'lemon';
    case ORANGE = 'orange';
    case WATERMELON = 'watermelon';

    public function reward(): int
    {
        return match ($this) {
            self::CHERRY => 10,
            self::LEMON => 20,
            self::ORANGE => 30,
            self::WATERMELON => 40,
        };
    }

    public static function all(): array
    {
        return [self::CHERRY, self::LEMON, self::ORANGE, self::WATERMELON];
    }
}