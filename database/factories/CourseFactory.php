<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Institute;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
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
            'code' => strtoupper(fake()->unique()->bothify('CRS-###??')),
            'course_type' => Course::TYPE_MULTI_MODULE,
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 0, 500),
            'status' => 'draft',
        ];
    }

    /**
     * Configure the course as a single-module course.
     */
    public function singleModule(): static
    {
        return $this->state(fn (array $attributes) => [
            'course_type' => Course::TYPE_SINGLE_MODULE,
        ]);
    }
}
