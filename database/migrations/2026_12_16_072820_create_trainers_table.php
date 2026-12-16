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
        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('institute_id')->constrained()->cascadeOnDelete();
            $table->foreignId('center_id')->nullable()->constrained('centers')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 50)->nullable();
            $table->string('name', 150);
            $table->string('slug', 180)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('designation', 100)->nullable();
            $table->string('specialization', 150)->nullable();
            $table->string('qualification', 150)->nullable();
            $table->string('experience', 100)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->text('address')->nullable();
            $table->string('state', 50)->nullable();
            $table->string('city', 50)->nullable();
            $table->string('pincode', 10)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['institute_id', 'code']);
            $table->index(['institute_id', 'center_id']);
            $table->index(['institute_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainers');
    }
};
