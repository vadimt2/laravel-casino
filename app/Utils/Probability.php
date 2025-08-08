<?php

class Probability
{
    public static function chance(int $percentage): bool
    {
        return rand(1, 100) <= $percentage;
    }
}