<?php

namespace DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Exceptions;

use Exception;

class BH1750Exception extends Exception
{
    public static function invalidProperty(string $name): static
    {
        return new static("Invalid property $name");
    }
}
