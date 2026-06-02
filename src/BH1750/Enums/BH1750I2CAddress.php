<?php

namespace DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums;

enum BH1750I2CAddress: int
{
    case ADDR_GROUNDED = 0x23;
    case ADDR_ENERGIZED = 0x5C;
}
