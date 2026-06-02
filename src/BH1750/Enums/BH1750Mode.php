<?php

namespace DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums;

enum BH1750Mode: int
{
    case SHUTDOWN = 0;
    case CONTINUOUS = 1;
    case ONE_SHOT = 2;
}
