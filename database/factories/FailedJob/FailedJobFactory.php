<?php

namespace Database\Factories\FailedJob;

use App\Models\FailedJob\FailedJob;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FailedJob>
 */
class FailedJobFactory extends Factory
{
    protected $model = FailedJob::class;

    public function definition(): array
    {
        return [
            FailedJob::UUID => (string) Str::uuid(),
            FailedJob::CONNECTION => 'database',
            FailedJob::QUEUE => $this->faker->word(),
            FailedJob::PAYLOAD => json_encode(['job' => 'ExampleJob', 'data' => ['id' => 1]]),
            FailedJob::EXCEPTION => $this->faker->paragraph(3),
            FailedJob::FAILED_AT => now()->subMinutes(rand(1, 60)),
        ];
    }
}
