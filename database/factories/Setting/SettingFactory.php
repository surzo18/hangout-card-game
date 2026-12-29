<?php

namespace Database\Factories\Setting;

use App\Models\Setting\Setting;
use App\Support\Enums\SettingType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(SettingType::cases());

        return [
            Setting::KEY => $this->faker->unique()->slug(2),
            Setting::TYPE => $type,
            Setting::VALUE => $this->generateValueForType($type),
            Setting::GROUP => $this->faker->randomElement(['general', 'email', 'system']),
            Setting::LABEL => $this->faker->sentence(3),
            Setting::DESCRIPTION => $this->faker->optional()->sentence(6),
        ];
    }

    /**
     * Generate a fake value based on the given SettingType.
     *
     * @param SettingType $type
     * @return string
     */
    protected function generateValueForType(SettingType $type): string
    {
        return match ($type) {
            SettingType::STRING => $this->faker->word(),
            SettingType::INT    => (string) $this->faker->numberBetween(1, 100),
            SettingType::BOOL   => (string) $this->faker->boolean(),
            SettingType::FLOAT  => (string) $this->faker->randomFloat(2, 0.1, 9.9),
            SettingType::JSON   => json_encode(['enabled' => true, 'limit' => 10]),
        };
    }
}
