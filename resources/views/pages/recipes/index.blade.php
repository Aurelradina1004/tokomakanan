@extends('layouts.site')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
    <section x-data="{ 
        loading: false, 
        viewMode: 'grid',
        activeFilters: @json($filters),
        showMobileFilters: false,
        favoriteRecipes: []
    }" 
    x-on:submit.window="if($event.target.closest('form[data-filter=recipes]')) { loading = true }" 
    class="py-16 bg-white/70 dark:bg-slate-950/60">
        @php
            $pageRecipes = collect($recipes->items());
            $averageRatingOnPage = $pageRecipes->average('average_rating');
            $averageTimeOnPage = $pageRecipes->average('total_time_minutes');
            $popularCategory = $pageRecipes
                ->flatMap(fn ($recipe) => $recipe->categories)
                ->groupBy('slug')
                ->sortByDesc(fn ($group) => $group->count())
                ->first();

            $categoryImageFallbacks = [
                'kue' => 'https://images.unsplash.com/photo-1542826438-68cd1f86fe27?auto=format&fit=crop&w=900&q=80',
                'cookies' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=900&q=80',
                'es-krim' => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=900&q=80',
                'minuman-dingin' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80',
                'dessert-tradisional' => 'https://images.unsplash.com/photo-1604908177412-dce2f1d41a1d?auto=format&fit=crop&w=900&q=80',
                'roti-pastry' => 'https://images.unsplash.com/photo-1589308078056-f04e9848ab1d?auto=format&fit=crop&w=900&q=80',
            ];
            $defaultFallbackImage = 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80';
        @endphp
        <!-- Hero Banner -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-pink-500 via-rose-500 to-purple-500">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80" alt="Aneka dessert colorful" class="absolute inset-0 h-full w-full object-cover opacity-40">
                <div class="relative px-6 py-16 sm:px-12 lg:px-16 text-white">
                    <div class="flex flex-col gap-4 max-w-3xl">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1 text-xs font-semibold uppercase tracking-widest">Koleksi Premium</span>
                        <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">Temukan Kreasi Dessert Favorit untuk Setiap Momen Spesial</h1>
                        <p class="text-base sm:text-lg text-white/80">Dari kue panggang tradisional hingga dessert modern, Dapur Manis mengkurasi inspirasi dapur terbaik dalam bahasa Indonesia. Jelajahi kategori andalan kami dan temukan resep yang sesuai dengan waktu serta tingkat keahlianmu.</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="#kategori-populer" class="inline-flex items-center gap-2 rounded-full bg-white text-pink-600 px-5 py-2 text-sm font-semibold hover:bg-pink-50 transition">
                                Telusuri kategori
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-full border border-white/60 px-5 py-2 text-sm font-semibold hover:bg-white/10 transition">
                                Bergabung sebagai kreator
                            </a>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3 mb-8">
                        <div class="rounded-2xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm flex items-center gap-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-rose-500/10 text-rose-500 dark:text-rose-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Rata-rata Waktu</p>
                                <p class="text-lg font-semibold text-slate-800 dark:text-white">{{ $averageTimeOnPage ? round($averageTimeOnPage) . ' menit' : '—' }}</p>
                                <p class="text-xs text-slate-400">Dari resep di halaman ini</p>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm flex items-center gap-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-500/10 text-amber-500 dark:text-amber-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Rating Rata-rata</p>
                                <p class="text-lg font-semibold text-slate-800 dark:text-white">{{ $averageRatingOnPage ? number_format($averageRatingOnPage, 1) : '—' }}</p>
                                <p class="text-xs text-slate-400">Mengacu pada ulasan yang disetujui</p>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm flex items-center gap-4">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-500/10 text-emerald-500 dark:text-emerald-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kategori Terfavorit</p>
                                <p class="text-lg font-semibold text-slate-800 dark:text-white">{{ $popularCategory?->first()?->name ?? 'Semua kategori' }}</p>
                                <p class="text-xs text-slate-400">Paling sering muncul di halaman ini</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Highlights -->
        <div id="kategori-populer" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
            <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-rose-400">Kategori unggulan</p>
                    <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Pilih Mood Dessert-mu</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-300 mt-2 max-w-2xl">Setiap kategori kami lengkapi dengan inspirasi dan tips khas Nusantara. Klik untuk membuka kumpulan resep dengan cita rasa yang kamu inginkan.</p>
                </div>
                <a href="{{ route('recipes.index') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-100 px-4 py-2 text-xs font-semibold text-rose-500 hover:bg-rose-50 dark:border-pink-900/40 dark:text-pink-200 dark:hover:bg-pink-900/20 transition">
                    Lihat semua resep
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @php
                    $spotlightContent = [
                        'kue' => [
                            'title' => 'Kue & Cake Artistik',
                            'description' => 'Padukan butter lembut, teknik dekor modern, dan rasa Nusantara untuk menghadirkan kue pesta paling berkesan.',
                            'image' => 'https://storage.googleapis.com/bakingworld-web-production/blog/content_banner/5ca7ad4ad0bb14cb8bba58c3c4faf4b7.jpg',
                        ],
                        'cookies' => [
                            'title' => 'Cookies Renyah',
                            'description' => 'Koleksi kue kering cantik untuk hampers, dari nastar klasik sampai cookies chewy bertekstur premium.',
                            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTukTVX-Ktq6kc2vE9gWjEkMzmcOoPGSyrDNQ&s',
                        ],
                        'es-krim' => [
                            'title' => 'Es Krim & Gelato',
                            'description' => 'Eksperimen rasa tropis seperti kelapa, mangga, dan matcha dengan teknik gelato lembut ala kafe.',
                            'image' => 'https://awsimages.detik.net.id/community/media/visual/2022/05/17/sejarah-gelato_169.jpeg?w=600&q=90',
                        ],
                        'minuman-dingin' => [
                            'title' => 'Minuman Dingin Kreatif',
                            'description' => 'Segarkan hari dengan mocktail bunga telang, es kopi susu gula aren, dan kreasi boba homemade favorit.',
                            'image' => 'https://cdn1-production-images-kly.akamaized.net/iUODPiuPfBHv7KzR3KwXqyGW1qg=/500x281/smart/filters:quality(75):strip_icc():format(webp)/kly-media-production/medias/4406680/original/058224100_1682488246-shutterstock_632732339.jpg',
                        ],
                        'dessert-tradisional' => [
                            'title' => 'Dessert Tradisional',
                            'description' => 'Takjil manis hingga jajan pasar klasik—semua disajikan dengan panduan yang mudah dan bahan lokal.',
                            'image' => 'https://cdn.prod.website-files.com/6212c5dfdff22d78304c0ef6/63bec95a958291f5fd6ed6f7_nagasari.webp',
                        ],
                        'roti-pastry' => [
                            'title' => 'Roti & Pastry Hangat',
                            'description' => 'Belajar laminasi croissant, roti sobek susu, sampai puff pastry gurih untuk sarapan akhir pekan.',
                            'image' => 'https://static.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/p2/250/2024/12/04/Screenshot-2024-12-04-170825-1298848159.png',
                        ],
                    ];

                    $highlightCategories = $categories->filter(fn ($category) => isset($spotlightContent[$category->slug]))
                        ->map(function ($category) use ($spotlightContent) {
                            $content = $spotlightContent[$category->slug];

                            return [
                                'title' => $content['title'],
                                'description' => $content['description'],
                                'image' => $content['image'],
                                'link' => route('recipes.index', ['category' => $category->slug]),
                                'name' => $category->name,
                            ];
                        })
                        ->values();
                @endphp

                @foreach ($highlightCategories as $spotlight)
                    <a href="{{ $spotlight['link'] }}" class="group relative block overflow-hidden rounded-3xl border border-rose-100/60 dark:border-pink-900/40 bg-white dark:bg-slate-900 shadow-lg transition hover:-translate-y-1 hover:shadow-xl">
                        <img src="{{ $spotlight['image'] }}" alt="{{ $spotlight['title'] }}" class="h-48 w-full object-cover opacity-80 transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/10 to-transparent pointer-events-none"></div>
                        <div class="relative p-6 space-y-3 text-white">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wide">{{ $spotlight['name'] }}</span>
                            <h3 class="text-xl font-semibold">{{ $spotlight['title'] }}</h3>
                            <p class="text-sm text-white/80">{{ $spotlight['description'] }}</p>
                            <span class="inline-flex items-center gap-2 text-sm font-semibold text-pink-100 group-hover:text-white">
                                Lihat koleksi
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Mobile Filter Toggle -->
        <div class="lg:hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
            <button @click="showMobileFilters = !showMobileFilters" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-rose-500 text-white font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
                Filter Resep
            </button>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar Filters -->
                <aside :class="showMobileFilters ? 'block' : 'hidden'" class="lg:block lg:w-64 space-y-6">
                    <div class="bg-white dark:bg-slate-900 border border-rose-100/60 dark:border-slate-800 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold text-slate-800 dark:text-white">Filter Resep</h2>
                            <button @click="showMobileFilters = false" class="lg:hidden text-slate-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        
                        <form method="GET" action="{{ route('recipes.index') }}" class="space-y-4" data-filter="recipes">
                            <div>
                                <label for="search" class="text-sm font-medium text-slate-500 dark:text-slate-300 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Cari
                                </label>
                                <input id="search" name="search" value="{{ $filters['search'] }}" type="text" class="mt-1 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent" placeholder="Nama resep atau bahan">
                            </div>
                            
                            <div>
                                <label for="category" class="text-sm font-medium text-slate-500 dark:text-slate-300 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    Kategori
                                </label>
                                <select id="category" name="category" class="mt-1 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                    <option value="">Semua</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="difficulty" class="text-sm font-medium text-slate-500 dark:text-slate-300 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    Tingkat Kesulitan
                                </label>
                                <select id="difficulty" name="difficulty" class="mt-1 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                    <option value="">Semua</option>
                                    <option value="easy" @selected($filters['difficulty'] === 'easy')>Mudah</option>
                                    <option value="medium" @selected($filters['difficulty'] === 'medium')>Sedang</option>
                                    <option value="hard" @selected($filters['difficulty'] === 'hard')>Sulit</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="duration" class="text-sm font-medium text-slate-500 dark:text-slate-300 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Durasi Memasak
                                </label>
                                <select id="duration" name="duration" class="mt-1 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                    <option value="">Semua</option>
                                    <option value="short" @selected($filters['duration'] === 'short')>< 30 menit</option>
                                    <option value="medium" @selected($filters['duration'] === 'medium')>30-60 menit</option>
                                    <option value="long" @selected($filters['duration'] === 'long')>> 60 menit</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="sort" class="text-sm font-medium text-slate-500 dark:text-slate-300 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" />
                                    </svg>
                                    Urutkan
                                </label>
                                <select id="sort" name="sort" class="mt-1 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                    <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                                    <option value="popular" @selected($filters['sort'] === 'popular')>Terpopuler</option>
                                    <option value="rating" @selected($filters['sort'] === 'rating')>Rating Tertinggi</option>
                                    <option value="easiest" @selected($filters['sort'] === 'easiest')>Paling Mudah</option>
                                    <option value="quickest" @selected($filters['sort'] === 'quickest')>Paling Cepat</option>
                                </select>
                            </div>
                            
                            <div class="flex gap-3 pt-2">
                                <button type="submit" class="flex-1 inline-flex justify-center rounded-full bg-rose-500 text-white px-4 py-2 text-sm font-medium hover:bg-rose-600 transition-colors focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                    Terapkan
                                </button>
                                <a href="{{ route('recipes.index') }}" class="inline-flex items-center justify-center rounded-full border border-rose-200 px-4 py-2 text-sm text-rose-500 hover:bg-rose-50 transition-colors">
                                    Reset
                                </a>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Popular Tags -->
                    <div class="bg-white dark:bg-slate-900 border border-rose-100/60 dark:border-slate-800 rounded-2xl p-6 shadow-sm">
                        <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-200 mb-3">Tag Populer</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach (['Coklat', 'Keju', 'Pandan', 'Kukus', 'Panggang', 'Tanpa Oven'] as $tag)
                                <a href="{{ route('recipes.index', ['search' => $tag]) }}" class="inline-block px-3 py-1 text-xs rounded-full bg-rose-100 text-rose-600 hover:bg-rose-200 transition-colors">
                                    {{ $tag }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Tips Section -->
                    <div class="bg-gradient-to-br from-rose-50 to-amber-50 dark:from-slate-800 dark:to-slate-900 border border-rose-100/60 dark:border-slate-700 rounded-2xl p-6 shadow-sm space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-200 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                            Tips Pencarian
                        </h3>
                        <p>Padukan filter kategori dan durasi untuk eksplorasi resep yang lebih cepat.</p>
                        <p>Cari bahan tertentu? Gunakan kolom pencarian untuk menemukan inspirasi sesuai bahan tersedia.</p>
                        <p>Klik tag populer untuk menemukan resep dengan tema tertentu.</p>
                    </div>
                </aside>
                
                <!-- Main Content -->
                <div class="flex-1">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                        <div>
                            <h1 class="text-3xl font-bold text-slate-800 dark:text-white">Katalog Resep</h1>
                            <p class="text-sm text-slate-500 dark:text-slate-300">{{ $recipes->total() }} resep ditemukan</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="inline-flex items-center rounded-full border border-rose-100 px-4 py-1 text-xs text-slate-500 dark:border-slate-700 dark:text-slate-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Data diperbarui {{ now()->diffForHumans() }}
                            </div>
                            
                            <!-- View Mode Toggle -->
                            <div class="inline-flex rounded-full border border-rose-100 dark:border-slate-700 p-1">
                                <button @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-rose-500 text-white' : 'text-slate-500'" class="inline-flex items-center justify-center w-8 h-8 rounded-full transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                </button>
                                <button @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-rose-500 text-white' : 'text-slate-500'" class="inline-flex items-center justify-center w-8 h-8 rounded-full transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Trending Recipes -->
                    @if(!isset($filters['search']) && !isset($filters['category']) && $recipes->onFirstPage())
                    <div class="mb-8 p-4 bg-gradient-to-r from-amber-50 to-rose-50 dark:from-slate-800 dark:to-slate-900 rounded-2xl border border-amber-100 dark:border-slate-700">
                        <div class="flex items-center gap-2 mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd" />
                            </svg>
                            <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-200">Resep Trending Minggu Ini</h3>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @forelse ($trendingRecipes ?? [] as $trending)
                                @php
                                    $trendingPrimaryCategory = $trending->categories->first();
                                    $trendingCover = $trending->cover_image_path
                                        ? Storage::url($trending->cover_image_path)
                                        : ($trendingPrimaryCategory?->slug && isset($categoryImageFallbacks[$trendingPrimaryCategory->slug])
                                            ? $categoryImageFallbacks[$trendingPrimaryCategory->slug]
                                            : $defaultFallbackImage);
                                @endphp
                                <a href="{{ route('recipes.show', $trending->slug) }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/50 dark:hover:bg-slate-800/50 transition-colors">
                                    <img src="{{ $trendingCover }}" alt="{{ $trending->title }}" class="w-12 h-12 rounded-lg object-cover" loading="lazy">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium text-slate-800 dark:text-white truncate">{{ $trending->title }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $trending->category->name ?? 'Tanpa kategori' }}</p>
                                    </div>
                                    <div class="text-xs text-amber-500 flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        {{ number_format($trending->average_rating, 1) }}
                                    </div>
                                </a>
                            @empty
                                <!-- Fallback if no trending recipes -->
                                <p class="col-span-full text-xs text-slate-500 dark:text-slate-400">Belum ada resep trending saat ini.</p>
                            @endforelse
                        </div>
                    </div>
                    @endif

                    <!-- Loading State -->
                    <template x-if="loading">
                        <div :class="viewMode === 'grid' ? 'grid gap-6 md:grid-cols-2 xl:grid-cols-3' : 'space-y-4'">
                            @for ($i = 0; $i < 6; $i++)
                                @if ($i % 2 == 0)
                                    <div class="animate-pulse rounded-2xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden">
                                        <div class="aspect-[4/3] bg-slate-200 dark:bg-slate-800"></div>
                                        <div class="p-5 space-y-3">
                                            <div class="h-3 w-24 bg-slate-200 dark:bg-slate-700 rounded"></div>
                                            <div class="h-4 w-3/4 bg-slate-200 dark:bg-slate-700 rounded"></div>
                                            <div class="h-3 w-full bg-slate-200 dark:bg-slate-700 rounded"></div>
                                        </div>
                                    </div>
                                @else
                                    <div class="animate-pulse rounded-2xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden flex">
                                        <div class="w-32 bg-slate-200 dark:bg-slate-800"></div>
                                        <div class="flex-1 p-5 space-y-3">
                                            <div class="h-3 w-24 bg-slate-200 dark:bg-slate-700 rounded"></div>
                                            <div class="h-4 w-3/4 bg-slate-200 dark:bg-slate-700 rounded"></div>
                                            <div class="h-3 w-full bg-slate-200 dark:bg-slate-700 rounded"></div>
                                        </div>
                                    </div>
                                @endif
                            @endfor
                        </div>
                    </template>

                    <!-- Recipe Cards -->
                    <div :class="[{ 'grid gap-6 md:grid-cols-2 xl:grid-cols-3': viewMode === 'grid', 'space-y-4': viewMode === 'list' }]" x-bind:class="{ hidden: loading }">
                        @php
                            $categoryEmojiMap = [
                                'kue' => '🍰',
                                'cookies' => '🍪',
                                'es-krim' => '🍨',
                                'minuman-dingin' => '🥤',
                                'dessert-tradisional' => '🍮',
                                'roti-pastry' => '🥐',
                            ];
                        @endphp
                        @forelse ($recipes as $recipe)
                                <!-- Grid View -->
                                @php
                                    $primaryCategory = $recipe->categories->first();
                                    $categorySlug = $primaryCategory?->slug;
                                    $categoryEmoji = $categorySlug ? ($categoryEmojiMap[$categorySlug] ?? '🍮') : '🍮';
                                @endphp

                                <article x-bind:class="{ 'hidden': viewMode !== 'grid' }" class="group flex flex-col overflow-hidden rounded-2xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 shadow transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                                    <a href="{{ route('recipes.show', $recipe->slug) }}" class="flex flex-col h-full">
                                        <div class="relative aspect-[4/3] bg-gradient-to-br from-rose-100 via-amber-100 to-orange-100 dark:from-slate-800 dark:via-slate-900 dark:to-slate-900 overflow-hidden">
                                            @php
                                                $coverImage = $recipe->cover_image_path
                                                    ? Storage::url($recipe->cover_image_path)
                                                    : ($categorySlug && isset($categoryImageFallbacks[$categorySlug])
                                                        ? $categoryImageFallbacks[$categorySlug]
                                                        : $defaultFallbackImage);
                                            @endphp
                                            <img src="{{ $coverImage }}" alt="{{ $recipe->title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy" />

                                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 via-slate-900/10 to-transparent pointer-events-none"></div>

                                            <div class="absolute inset-x-4 bottom-3 flex flex-wrap items-center justify-between gap-2 text-[11px] font-semibold uppercase tracking-wide text-white">
                                                <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-3 py-1 rounded-full">
                                                    <span>{{ $categoryEmoji }}</span>
                                                    <span>{{ $primaryCategory?->name ?? 'Tanpa Kategori' }}</span>
                                                </span>
                                                <span class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />
                                                    </svg>
                                                    {{ $recipe->total_time_minutes ?? '—' }} mnt
                                                </span>
                                            </div>

                                            <button @click.prevent.stop="toggleFavorite({{ $recipe->id }})" :class="favoriteRecipes.includes({{ $recipe->id }}) ? 'text-red-500' : 'text-white'" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 dark:bg-slate-800/90 flex items-center justify-center shadow-md hover:bg-white dark:hover:bg-slate-800 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="flex flex-1 flex-col gap-4 p-5">
                                            <div class="space-y-2">
                                                <h2 class="text-xl font-semibold text-slate-800 dark:text-white line-clamp-2">{{ $recipe->title }}</h2>
                                                <p class="text-sm text-slate-500 dark:text-slate-300 line-clamp-3">{{ $recipe->summary }}</p>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 dark:text-slate-400">
                                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100/70 dark:bg-amber-900/30 px-2.5 py-1 text-amber-600 dark:text-amber-300">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                    {{ number_format($recipe->average_rating, 1) }}
                                                </span>
                                                <span class="text-slate-400 dark:text-slate-500">{{ $recipe->reviews_count }} ulasan</span>
                                                <span class="hidden sm:inline text-slate-400">•</span>
                                                <span class="inline-flex items-center gap-1 rounded-full bg-rose-100/70 dark:bg-rose-900/30 px-2.5 py-1 text-rose-500 dark:text-rose-200">
                                                    @include('pages.recipes.partials.difficulty-badge', [
                                                        'difficulty' => $recipe->difficulty,
                                                        'variant' => 'text'
                                                    ])
                                                </span>
                                                @if($recipe->servings)
                                                    <span class="hidden sm:inline-flex items-center gap-1 rounded-full bg-slate-100 dark:bg-slate-800/80 px-2.5 py-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                                        </svg>
                                                        {{ $recipe->servings }} porsi
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="mt-auto flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-2">
                                                    <img src="{{ $recipe->author?->avatar_url ?? 'https://ui-avatars.com/api/?name=Guest&background=FBCFE8&color=831843' }}" alt="{{ $recipe->author->name ?? 'Kreator resep' }}" class="w-8 h-8 rounded-full shadow" loading="lazy">
                                                    <div class="leading-tight">
                                                        <p class="text-xs font-medium text-slate-600 dark:text-slate-300">{{ $recipe->author->name ?? 'Kreator Tamu' }}</p>
                                                        <p class="text-[11px] text-slate-400">Kreator Resep</p>
                                                    </div>
                                                </div>
                                                <span class="inline-flex items-center gap-2 rounded-full border border-rose-100/60 dark:border-slate-700 px-4 py-1 text-xs font-semibold text-rose-500 dark:text-rose-200 group-hover:bg-rose-500 group-hover:text-white transition-colors">
                                                    Jelajahi Resep
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </article>
                                
                                <!-- List View -->
                                <article :class="{ 'hidden': viewMode !== 'list' }" class="group bg-white dark:bg-slate-900 rounded-2xl border border-rose-100/60 dark:border-slate-800 shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 flex">
                                    <a href="{{ route('recipes.show', $recipe->slug) }}" class="flex flex-col sm:flex-row w-full">
                                        <div class="w-full sm:w-48 h-48 sm:h-auto aspect-square sm:aspect-auto bg-gradient-to-br from-rose-100 to-amber-100 relative overflow-hidden">
                                            @php
                                                $listCoverImage = $recipe->cover_image_path
                                                    ? Storage::url($recipe->cover_image_path)
                                                    : ($categorySlug && isset($categoryImageFallbacks[$categorySlug])
                                                        ? $categoryImageFallbacks[$categorySlug]
                                                        : $defaultFallbackImage);
                                            @endphp
                                            <img src="{{ $listCoverImage }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" />
                                            
                                            <!-- Favorite Button -->
                                            <button @click.prevent.stop="toggleFavorite({{ $recipe->id }})" :class="favoriteRecipes.includes({{ $recipe->id }}) ? 'text-red-500' : 'text-white'" class="absolute top-3 right-3 w-10 h-10 rounded-full bg-white/90 dark:bg-slate-800/90 flex items-center justify-center shadow-md hover:bg-white dark:hover:bg-slate-800 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        <div class="flex-1 p-5 space-y-3">
                                            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-rose-500">
                                                <span>{{ $primaryCategory?->name ?? 'Tanpa Kategori' }}</span>
                                                <span>•</span>
                                                <span>{{ $recipe->total_time_minutes ?? '—' }} menit</span>
                                                <span>•</span>
                                                @include('pages.recipes.partials.difficulty-badge', [
                                                    'difficulty' => $recipe->difficulty,
                                                    'variant' => 'text'
                                                ])
                                            </div>
                                            <h2 class="text-lg font-semibold text-slate-800 dark:text-white">{{ $recipe->title }}</h2>
                                            <p class="text-sm text-slate-500 dark:text-slate-300 line-clamp-2">{{ $recipe->summary }}</p>
                                            
                                            <!-- Rating and Reviews -->
                                            <div class="flex items-center justify-between pt-2">
                                                <div class="flex items-center gap-2 text-xs text-amber-500">
                                                    <span>★ {{ number_format($recipe->average_rating, 1) }}</span>
                                                    <span class="text-slate-400">({{ $recipe->reviews_count }} ulasan)</span>
                                                </div>
                                                
                                                <!-- Author -->
                                                <div class="flex items-center gap-2">
                                                    <img src="{{ $recipe->author?->avatar_url ?? 'https://ui-avatars.com/api/?name=Guest&background=FBCFE8&color=831843' }}" alt="{{ $recipe->author->name ?? 'Anonymous' }}" class="w-6 h-6 rounded-full">
                                                    <span class="text-xs text-slate-600 dark:text-slate-400">{{ $recipe->author->name ?? 'Anonymous' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </article>
                        @empty
                            <div class="col-span-full text-center py-16">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <h3 class="mt-2 text-lg font-medium text-slate-900 dark:text-white">Tidak ada resep ditemukan</h3>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba ubah filter atau kata kunci pencarian Anda.</p>
                                <div class="mt-6">
                                    <a href="{{ route('recipes.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-rose-500 hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500">
                                        Reset Filter
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-10">
                        {{ $recipes->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('recipeIndex', () => ({
                toggleFavorite(recipeId) {
                    if (this.favoriteRecipes.includes(recipeId)) {
                        this.favoriteRecipes = this.favoriteRecipes.filter(id => id !== recipeId);
                        // Remove from favorites API call
                    } else {
                        this.favoriteRecipes.push(recipeId);
                        // Add to favorites API call
                    }
                }
            }));
        });
    </script>
@endsection