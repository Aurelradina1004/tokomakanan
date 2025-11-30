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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('summary')->nullable();
            $table->string('difficulty', 20)->default('easy');
            $table->unsignedSmallInteger('prep_time_minutes')->nullable();
            $table->unsignedSmallInteger('cook_time_minutes')->nullable();
            $table->unsignedSmallInteger('additional_time_minutes')->nullable();
            $table->unsignedSmallInteger('total_time_minutes')->nullable();
            $table->unsignedSmallInteger('servings')->default(1);
            $table->unsignedSmallInteger('calories_per_serving')->nullable();
            $table->string('cover_image_path')->nullable();
            $table->json('gallery_paths')->nullable();
            $table->longText('ingredients');
            $table->longText('instructions');
            $table->text('tips')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedInteger('view_count')->default(0);
            $table->timestamps();

            $table->index(['user_id', 'is_published']);
            $table->index('difficulty');
            $table->index('published_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
