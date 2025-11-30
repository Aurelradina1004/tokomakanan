<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
        ]);

        User::query()->updateOrCreate(
            ['email' => 'admin@dapurmanis.local'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'member@dapurmanis.local'],
            [
                'name' => 'Member Demo',
                'username' => 'member',
                'password' => bcrypt('password'),
                'role' => 'member',
                'status' => 'active',
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]
        );

        if (app()->environment(['local', 'development'])) {
            $this->call(SampleContentSeeder::class);
        }
    }
}
