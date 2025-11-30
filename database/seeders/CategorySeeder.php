<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        static::seedDefaults();
    }

    public static function seedDefaults(): Collection
    {
        $categories = [
            ['name' => 'Kue', 'icon' => '🍰'],
            ['name' => 'Cookies', 'icon' => '🍪'],
            ['name' => 'Es Krim', 'icon' => '🍨'],
            ['name' => 'Minuman Dingin', 'icon' => '🥤'],
            ['name' => 'Dessert Tradisional', 'icon' => '🥮'],
            ['name' => 'Roti & Pastry', 'icon' => '🥐'],
        ];

        return collect($categories)->map(function (array $category, int $index) {
            return Category::firstOrCreate(
                [
                    'slug' => Str::slug($category['name']),
                ],
                [
                    'name' => $category['name'],
                    'icon_path' => $category['icon'],
                    'display_order' => $index + 1,
                ]
            );
        });
    }
}
