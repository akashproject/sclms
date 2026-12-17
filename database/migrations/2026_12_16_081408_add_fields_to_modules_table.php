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
        Schema::table('modules', function (Blueprint $table) {
            $table->string('code', 50)->nullable()->after('institute_id');
            $table->string('slug')->nullable()->after('title');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('description');
            $table->foreignId('standalone_course_id')->nullable()->after('status')->constrained('courses')->nullOnDelete();
            $table->index(['institute_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropForeign(['standalone_course_id']);
            $table->dropIndex(['institute_id', 'status']);
            $table->dropColumn(['code', 'slug', 'status', 'standalone_course_id']);
        });
    }
};
