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
        Schema::table('courses', function (Blueprint $table) {
            $table->string('code', 50)->nullable()->after('institute_id');
            $table->text('excerpt')->nullable()->after('slug');
            $table->longText('description')->nullable()->change();
            $table->string('featured_image')->nullable()->after('description');
            $table->string('banner_image')->nullable()->after('featured_image');
            $table->foreignId('teacher_id')->nullable()->after('banner_image')->constrained('teachers')->nullOnDelete();
            $table->string('author_type', 50)->nullable()->after('teacher_id');
            $table->unsignedBigInteger('author_id')->nullable()->after('author_type');
            $table->string('author_name')->nullable()->after('author_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['teacher_id']);
            $table->dropColumn([
                'code',
                'excerpt',
                'featured_image',
                'banner_image',
                'teacher_id',
                'author_type',
                'author_id',
                'author_name',
            ]);
        });
    }
};
