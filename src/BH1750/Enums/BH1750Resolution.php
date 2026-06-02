<?php

namespace DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums;

enum BH1750Resolution: int
{
    case MID = 0; // 1 lx resolution (H-Resolution Mode)
    case HIGH = 1; // 0.5 lx resolution (H-Resolution Mode 2)
    case LOW = 3; // 4 lx resolution (L-Resolution Mode)

    /**
     * HIGH resolution halves the raw reading before dividing by 1.2.
     */
    public function divisor(): float
    {
        return match ($this) {
            self::HIGH => 2.0,
            default => 1.0,
        };
    }
}
