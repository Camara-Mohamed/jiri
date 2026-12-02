<?php

namespace Database\Factories;

use App\Enums\JiriStatus;
use App\Models\Jiri;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Jiri>
 */
class JiriFactory extends Factory
{
    protected $model = Jiri::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(3),
            'date' => $this->faker->date(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'local' => sprintf(
                '%s%02d',
                strtoupper($this->faker->randomLetter()),
                $this->faker->numberBetween(1, 20)
            ),
            'status' => $this->faker->randomElement(JiriStatus::cases()),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
