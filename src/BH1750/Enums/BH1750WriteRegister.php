<?php

namespace DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums;

enum BH1750WriteRegister: int
{
    case POWER_DOWN = 0x00;
    case POWER_ON = 0x01;
    case RESET = 0x07;
}
