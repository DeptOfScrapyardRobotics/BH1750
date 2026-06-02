<?php

namespace DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Factory;

use BareMetal\CircuitFactory;
use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\BH1750;
use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums\BH1750Mode;
use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums\BH1750Resolution;
use Exception;
use Waveforms\Carriers\I2C\Factory\I2CConnectionBuilder;

class BH1750Factory extends CircuitFactory
{
    public ?I2CConnectionBuilder $connection = null;

    protected BH1750Mode $mode_enum = BH1750Mode::CONTINUOUS;

    protected BH1750Resolution $resolution_enum = BH1750Resolution::HIGH;

    public function __construct(
        public I2CConnectionBuilder $i2c_connection,

    ) {}

    public function i2c(string|int $chip_device, int $slave_address): static
    {
        $this->connection = $this->i2c_connection->firstly($chip_device)
            ->slaveAddress($slave_address);

        return $this;
    }

    public function create(): BH1750
    {
        $carrier = $this->connection?->boot();
        if (is_null($carrier)) {
            throw new Exception('A connection was not registered.');
        }

        return new BH1750(
            $carrier,
            $this->mode_enum,
            $this->resolution_enum
        );
    }
}
