<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\Institute;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Center>
 */
class CenterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->company().' Center';

        return [
            'institute_id' => Institute::factory(),
            'code' => strtoupper(fake()->unique()->bothify('CTR-###??')),
            'name' => $name,
            'slug' => Str::slug($name),
            'email' => fake()->unique()->safeEmail(),
            'mobile' => fake()->numerify('9#########'),
            'status' => 'active',
        ];
    }
}
