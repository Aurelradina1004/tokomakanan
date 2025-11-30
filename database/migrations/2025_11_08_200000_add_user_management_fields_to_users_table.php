<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default('active')->after('role');
            $table->string('country_code', 2)->nullable()->after('status');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->unsignedInteger('login_count')->default(0)->after('last_login_at');
            $table->timestamp('banned_at')->nullable()->after('login_count');
            $table->text('banned_reason')->nullable()->after('banned_at');
            $table->foreignId('banned_by_id')->nullable()->after('banned_reason')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('banned_by_id');
            $table->dropColumn([
                'status',
                'country_code',
                'last_login_at',
                'login_count',
                'banned_at',
                'banned_reason',
            ]);
        });
    }
};
