<?php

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
        if (! Schema::hasColumn('chapters', 'thumbnail_image')) {
            Schema::table('chapters', function (Blueprint $table) {
                $table->string('thumbnail_image')->nullable()->after('description');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('chapters', 'thumbnail_image')) {
            Schema::table('chapters', function (Blueprint $table) {
                $table->dropColumn('thumbnail_image');
            });
        }
    }
};
