<?php

namespace Database\Factories;

use App\Models\Chapter;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Chapter>
 */
class ChapterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'module_id' => Module::factory(),
            'title' => fake()->sentence(4),
            'type' => Chapter::TYPE_VIDEO,
            'description' => fake()->sentence(),
            'video_url' => 'https://example.com/videos/'.fake()->slug().'.mp4',
            'duration_minutes' => fake()->numberBetween(5, 60),
            'order' => 1,
            'is_preview' => false,
        ];
    }

    /**
     * Configure the chapter as a PDF chapter.
     */
    public function pdf(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Chapter::TYPE_PDF,
            'content_path' => '/storage/chapters/pdfs/'.fake()->slug().'.pdf',
            'video_url' => null,
        ]);
    }
}
