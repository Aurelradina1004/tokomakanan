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
        Schema::table('galleries', function (Blueprint $table) {
            $table->string('moderation_status')->default('pending')->index();
            $table->foreignId('moderated_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('moderation_notes')->nullable();
            $table->timestamp('featured_at')->nullable();
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->string('moderation_status')->default('pending')->index();
            $table->foreignId('moderated_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('moderation_notes')->nullable();
            $table->timestamp('hidden_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['moderation_status', 'moderation_notes', 'featured_at']);
            $table->dropConstrainedForeignId('moderated_by_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['moderation_status', 'moderation_notes', 'hidden_at']);
            $table->dropConstrainedForeignId('moderated_by_id');
        });
    }
};
