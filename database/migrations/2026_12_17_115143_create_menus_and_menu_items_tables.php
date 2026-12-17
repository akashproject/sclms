<?php

use Database\Seeders\MenuSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('menus')) {
            Schema::create('menus', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('name');
                $table->string('machine_name')->unique();
                $table->string('scope', 30)->default('global');
                $table->string('location', 30)->default('sidebar');
                $table->foreignId('institute_id')->nullable()->constrained()->cascadeOnDelete();
                $table->json('roles')->nullable();
                $table->string('description')->nullable();
                $table->string('status', 1)->default('1');
                $table->timestamps();
                $table->softDeletes();

                $table->index(['scope', 'location', 'status']);
                $table->index(['institute_id', 'scope', 'location']);
            });
        }

        if (! Schema::hasTable('menu_items')) {
            Schema::create('menu_items', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
                $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
                $table->string('title');
                $table->string('url')->nullable();
                $table->string('route_name')->nullable();
                $table->json('active_patterns')->nullable();
                $table->string('type', 20)->default('link');
                $table->string('target', 20)->default('_self');
                $table->string('icon_class')->nullable();
                $table->string('custom_class')->nullable();
                $table->string('custom_id')->nullable();
                $table->json('roles')->nullable();
                $table->string('permission')->nullable();
                $table->integer('order')->default(0);
                $table->string('status', 1)->default('1');
                $table->timestamps();

                $table->index(['menu_id', 'parent_id', 'order']);
            });
        }

        (new MenuSeeder)->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
    }
};
