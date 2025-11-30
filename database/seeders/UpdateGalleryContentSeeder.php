<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateGalleryContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Puding Mangga Lapis Kelapa yang Segar',
                'description' => <<<HTML
<p>Puding mangga ini menggabungkan kelembutan lapisan kelapa dengan manis asam buah mangga matang. Cocok disajikan untuk hidangan penutup keluarga atau pesta kecil di rumah.</p>
<h4>Langkah Singkat</h4>
<ol>
    <li><strong>Lapisan Mangga:</strong> Blender mangga matang dengan sedikit gula dan air jeruk nipis, lalu masak bersama agar-agar bubuk hingga mendidih.</li>
    <li><strong>Lapisan Kelapa:</strong> Campur santan, susu cair, sedikit gula, serta daun pandan. Masak dengan api kecil sampai mendidih sambil terus diaduk.</li>
    <li><strong>Penyusunan:</strong> Tuang lapisan mangga ke cetakan dan biarkan setengah beku. Tuang lapisan kelapa di atasnya, kemudian dinginkan minimal 3 jam.</li>
</ol>
<p><em>Tips:</em> Tambahkan potongan mangga segar sebagai garnish tepat sebelum disajikan untuk menambah tekstur dan tampilan.</p>
HTML,
                'image_url' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=1200&q=80',
                'tags' => ['puding', 'mangga', 'dessert dingin'],
            ],
            [
                'title' => 'Kue Lapis Legit Gulung ala Rumahan',
                'description' => <<<HTML
<p>Lapis legit gulung ini memadukan aroma rempah khas dengan tampilan cantik yang rapi. Teknik pemanggangan per lapis membuat teksturnya lembut dan kaya rasa.</p>
<h4>Langkah Singkat</h4>
<ol>
    <li><strong>Siapkan Adonan:</strong> Kocok mentega dan gula hingga mengembang, masukkan kuning telur satu per satu, lalu campur dengan tepung dan rempah.</li>
    <li><strong>Panggang Per Lapis:</strong> Oles tipis loyang dengan mentega, tuang adonan tipis, panggang 5 menit, kemudian ulangi sampai adonan habis.</li>
    <li><strong>Gulung:</strong> Setelah matang, keluarkan dari loyang, beri selai nanas tipis, lalu gulung dengan bantuan kertas roti.</li>
</ol>
<p><em>Tips:</em> Istirahatkan kue di suhu ruang sebelum dipotong agar lapisan tidak retak.</p>
HTML,
                'image_url' => 'https://images.unsplash.com/photo-1612874472795-1416938c8fa7?auto=format&fit=crop&w=1200&q=80',
                'tags' => ['kue tradisional', 'lapis legit', 'baking'],
            ],
            [
                'title' => 'Es Kopi Cincau Susu Gula Aren',
                'description' => <<<HTML
<p>Minuman dingin favorit ini menghadirkan kombinasi kopi robusta, susu segar, serta gula aren cair yang harum dengan topping cincau kenyal.</p>
<h4>Langkah Singkat</h4>
<ol>
    <li><strong>Siapkan Bahan:</strong> Seduh kopi robusta pekat dan dinginkan. Potong cincau hitam dadu kecil.</li>
    <li><strong>Paduan Gula Aren:</strong> Rebus gula aren dengan sedikit air dan daun pandan hingga larut.</li>
    <li><strong>Penyajian:</strong> Susun cincau di dasar gelas, tambahkan es batu, tuang susu segar, sirup gula aren, lalu kopi.</li>
</ol>
<p><em>Tips:</em> Aduk sebelum diminum agar manisnya merata. Gunakan susu evaporasi untuk rasa lebih creamy.</p>
HTML,
                'image_url' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?auto=format&fit=crop&w=1200&q=80',
                'tags' => ['minuman', 'kopi', 'cincau'],
            ],
            [
                'title' => 'Cheesecake Matcha Panggang Anti Gagal',
                'description' => <<<HTML
<p>Cheesecake matcha ini menawarkan perpaduan manis gurih keju krim dengan aroma teh hijau. Teksturnya padat namun tetap lembut.</p>
<h4>Langkah Singkat</h4>
<ol>
    <li><strong>Dasar Biskuit:</strong> Hancurkan biskuit gandum, campur dengan mentega leleh, tekan ke dasar loyang spring form.</li>
    <li><strong>Adonan Keju:</strong> Kocok cream cheese, gula, dan telur. Tambahkan krim kental serta bubuk matcha yang sudah diayak.</li>
    <li><strong>Panggang:</strong> Panggang dengan metode bain-marie suhu 150°C selama 45–50 menit. Dinginkan semalam sebelum disajikan.</li>
</ol>
<p><em>Tips:</em> Gunakan matcha grade kuliner agar warna tetap hijau cantik dan rasa tidak terlalu pahit.</p>
HTML,
                'image_url' => 'https://images.unsplash.com/photo-1505250469679-203ad9ced0cb?auto=format&fit=crop&w=1200&q=80',
                'tags' => ['cheesecake', 'matcha', 'baking'],
            ],
            [
                'title' => 'Klepon Ubi Ungu dengan Isian Gula Melaka',
                'description' => <<<HTML
<p>Klepon klasik diberi sentuhan ubi ungu untuk warna menarik dan rasa manis alami. Baluran kelapa parut menambah gurih setiap gigitannya.</p>
<h4>Langkah Singkat</h4>
<ol>
    <li><strong>Adonan Ubi:</strong> Kukus ubi ungu, haluskan, kemudian campur dengan tepung ketan, tepung tapioka, dan air hangat.</li>
    <li><strong>Isian:</strong> Potong gula melaka (gula aren padat) kecil-kecil untuk memudahkan pengisian.</li>
    <li><strong>Pemasakan:</strong> Bentuk adonan menjadi bola, isi dengan gula, rebus hingga mengambang, lalu gulingkan di kelapa parut.</li>
</ol>
<p><em>Tips:</em> Campur kelapa parut dengan sedikit garam dan daun pandan saat kukus agar aromanya lebih menggoda.</p>
HTML,
                'image_url' => 'https://images.unsplash.com/photo-1589308078056-f04e9848ab1d?auto=format&fit=crop&w=1200&q=80',
                'tags' => ['jajan pasar', 'klepon', 'ubi ungu'],
            ],
        ];

        $existingGalleries = Gallery::orderBy('id')->take(count($galleries))->get();

        foreach ($galleries as $index => $data) {
            $gallery = $existingGalleries[$index] ?? new Gallery([
                'user_id' => Gallery::query()->inRandomOrder()->value('user_id') ?? 1,
                'recipe_id' => Gallery::query()->inRandomOrder()->value('recipe_id'),
            ]);

            if (! $gallery->exists) {
                $gallery->created_at = now();
            }

            $slugBase = Str::slug($data['title']);
            $slug = $gallery->exists ? "{$slugBase}-{$gallery->id}" : $slugBase;
            $imagePath = "galleries/{$slug}.jpg";

            $gallery->forceFill([
                'title' => $data['title'],
                'slug' => $slug,
                'description' => $data['description'],
                'image_path' => $imagePath,
                'tags' => $data['tags'],
                'is_public' => true,
                'published_at' => now(),
                'approved_at' => now(),
                'updated_at' => now(),
            ])->save();

            if (! Storage::disk('public')->exists($imagePath)) {
                $response = Http::timeout(20)->get($data['image_url']);

                if ($response->successful()) {
                    Storage::disk('public')->put($imagePath, $response->body());
                }
            }
        }
    }
}
