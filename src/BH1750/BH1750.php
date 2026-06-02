<?php

namespace DeptOfScrapyardRobotics\Sensors\BH1750\BH1750;

use BareMetal\IntegratedCircuit;
use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Concerns\BH1750API;
use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums\BH1750Mode;
use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Enums\BH1750Resolution;
use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Exceptions\BH1750Exception;
use DeptOfScrapyardRobotics\Sensors\BH1750\BH1750\Factory\BH1750Factory;
use Exception;
use RealityInterface\Sensors\Attributes\MeasuresLuminance;
use RealityInterface\Sensors\Contracts\Applied\AmbientLighting\SingleChannelLuxSensor;
use RealityInterface\Sensors\Enums\SensorType;
use Waveforms\Carriers\I2C\I2C;
use Waveforms\Carriers\I2C\I2CDevice;

/**
 * @property int _settings
 * @property float lux
 * @property int _raw_reading
 */
#[MeasuresLuminance(SensorType::LUX)]
class BH1750 extends IntegratedCircuit implements SingleChannelLuxSensor
{
    use BH1750API;

    protected bool $booted = false;

    public function __construct(
        protected readonly I2CDevice $carrier,
        protected BH1750Mode $mode_enum,
        protected BH1750Resolution $resolution_enum
    ) {
        $this->boot();
    }

    public function getLuminance(): int|float
    {
        return $this->lux;
    }

    /**
     * @throws BH1750Exception
     */
    public function __get(string $name): float|int
    {
        return match ($name) {
            'lux' => $this->lux(),
            '_settings' => $this->getSettings(),
            '_raw_reading' => $this->rawReading(),
            default => throw BH1750Exception::invalidProperty($name)
        };
    }

    /**
     * @throws BH1750Exception
     */
    public function __set(string $name, mixed $value): void
    {
        match ($name) {
            '_settings' => $this->setSettings($value),
            '_write' => $this->write($value),
            default => throw BH1750Exception::invalidProperty($name)
        };
    }

    protected function boot(): void
    {
        if (! $this->booted) {
            $this->initialize();
            $this->booted = true;
        }
    }

    /**
     * @throws Exception
     */
    public static function connection(string $driver): BH1750Factory
    {
        return new BH1750Factory(
            I2C::connection($driver)
        );
    }
}
