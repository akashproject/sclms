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
        Schema::table('chapters', function (Blueprint $table) {
            $table->enum('type', ['pdf', 'video'])->default('video')->after('title');
            $table->string('content_path')->nullable()->after('description');
            $table->string('video_url')->nullable()->after('content_path');
            $table->unsignedInteger('duration_minutes')->nullable()->after('video_url');
            $table->boolean('is_preview')->default(false)->after('duration_minutes');
            $table->index(['module_id', 'order']);
            $table->index(['module_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chapters', function (Blueprint $table) {
            $table->dropIndex(['module_id', 'order']);
            $table->dropIndex(['module_id', 'type']);
            $table->dropColumn(['type', 'content_path', 'video_url', 'duration_minutes', 'is_preview']);
        });
    }
};
