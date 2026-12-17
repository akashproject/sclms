<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'menu_id' => Menu::factory(),
            'parent_id' => null,
            'title' => fake()->words(2, true),
            'url' => '/'.fake()->slug(),
            'route_name' => null,
            'active_patterns' => null,
            'type' => 'link',
            'target' => '_self',
            'icon_class' => 'bx bx-link',
            'custom_class' => null,
            'custom_id' => null,
            'roles' => [],
            'permission' => null,
            'order' => 0,
            'status' => '1',
        ];
    }
}
