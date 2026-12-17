<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'machine_name' => Str::slug($name, '_'),
            'scope' => Menu::SCOPE_GLOBAL,
            'location' => Menu::LOCATION_SIDEBAR,
            'institute_id' => null,
            'roles' => [],
            'description' => fake()->sentence(),
            'status' => '1',
        ];
    }
}
