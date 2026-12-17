<?php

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
        if (! Schema::hasTable('menu_items')) {
            return;
        }

        MenuItem::query()
            ->where('route_name', 'student-dashboard')
            ->get()
            ->each(function (MenuItem $item): void {
                $item->update([
                    'route_name' => 'institute-dashboard',
                    'url' => '/',
                    'active_patterns' => ['institute-dashboard', 'student-dashboard'],
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('menu_items')) {
            return;
        }

        MenuItem::query()
            ->whereHas('menu', fn ($q) => $q->where('machine_name', 'student_sidebar'))
            ->where('route_name', 'institute-dashboard')
            ->get()
            ->each(function (MenuItem $item): void {
                $item->update([
                    'route_name' => 'student-dashboard',
                    'url' => '/student',
                    'active_patterns' => ['student-dashboard'],
                ]);
            });
    }
};
