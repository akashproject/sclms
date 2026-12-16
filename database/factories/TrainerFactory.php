<?php

namespace Database\Factories;

use App\Models\Institute;
use App\Models\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Trainer>
 */
class TrainerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'institute_id' => Institute::factory(),
            'center_id' => null,
            'code' => strtoupper(fake()->unique()->bothify('TRN-###??')),
            'name' => $name,
            'slug' => Str::slug($name),
            'email' => fake()->unique()->safeEmail(),
            'mobile' => fake()->numerify('9#########'),
            'designation' => fake()->jobTitle(),
            'specialization' => fake()->randomElement(['Web Development', 'Data Science', 'Accounting & Finance', 'Digital Marketing', 'Soft Skills']),
            'qualification' => fake()->randomElement(['B.Tech', 'M.Tech', 'MCA', 'MBA', 'Certified Instructor']),
            'experience' => fake()->numberBetween(1, 15).' Years',
            'bio' => fake()->paragraph(),
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the trainer is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
