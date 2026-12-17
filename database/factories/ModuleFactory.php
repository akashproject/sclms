<?php

namespace Database\Factories;

use App\Models\Institute;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Module>
 */
class ModuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'institute_id' => Institute::factory(),
            'code' => strtoupper(fake()->unique()->bothify('MOD-###??')),
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(),
            'status' => 'active',
            'standalone_course_id' => null,
        ];
    }
}
