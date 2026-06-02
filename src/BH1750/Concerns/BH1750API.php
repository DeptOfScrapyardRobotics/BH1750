<?php

namespace DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Concerns;

use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums\BH1750WriteRegister;

trait BH1750API
{
    protected int $settings_byte = 0;

    public function initialize(): void
    {
        $this->_settings = ($this->mode_enum->value << 4) | $this->resolution_enum->value;
    }

    public function getSettings(): int
    {
        return $this->settings_byte;
    }

    public function setSettings(int $value): void
    {
        $this->settings_byte = $value;
        $this->carrier->write([$value & 0xFF]);
        usleep(180000);
    }

    public function rawReading(): int
    {
        $bytes = $this->carrier->read(2);

        return isset($bytes[0], $bytes[1]) ? (($bytes[0] << 8) | $bytes[1]) : -1;
    }

    public function lux(): float
    {
        return $this->convertToLux($this->rawReading());
    }

    public function convertToLux(int $raw_lux): float
    {
        return ($raw_lux / 1.2) / $this->resolution_enum->divisor();
    }

    public function write(BH1750WriteRegister $cmd): void
    {
        $this->carrier->write([$cmd->value]);
    }
}
