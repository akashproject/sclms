<?php

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('menus') || ! Schema::hasTable('menu_items')) {
            return;
        }

        $studentMenu = Menu::query()->where('machine_name', 'student_sidebar')->first();

        if (! $studentMenu instanceof Menu) {
            return;
        }

        $alreadyExists = MenuItem::query()
            ->where('menu_id', $studentMenu->id)
            ->whereNull('parent_id')
            ->where('route_name', 'institute-courses')
            ->exists();

        if ($alreadyExists) {
            return;
        }

        MenuItem::query()
            ->where('menu_id', $studentMenu->id)
            ->whereNull('parent_id')
            ->where('order', '>=', 1)
            ->increment('order');

        MenuItem::create([
            'menu_id' => $studentMenu->id,
            'parent_id' => null,
            'title' => 'Courses',
            'url' => '/courses',
            'route_name' => 'institute-courses',
            'active_patterns' => ['institute-courses', 'student-courses*'],
            'type' => 'link',
            'target' => '_self',
            'icon_class' => 'fa-solid fa-book-open',
            'roles' => ['student'],
            'order' => 1,
            'status' => '1',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('menus') || ! Schema::hasTable('menu_items')) {
            return;
        }

        $studentMenu = Menu::query()->where('machine_name', 'student_sidebar')->first();

        if (! $studentMenu instanceof Menu) {
            return;
        }

        MenuItem::query()
            ->where('menu_id', $studentMenu->id)
            ->whereNull('parent_id')
            ->where('route_name', 'institute-courses')
            ->delete();
    }
};
