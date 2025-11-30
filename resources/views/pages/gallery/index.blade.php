@extends('layouts.site')

@php
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
    <!-- Hero Section with Feminine Design -->
    <section class="relative overflow-hidden bg-gradient-to-br from-pink-50 via-purple-50 to-rose-50 dark:from-pink-950 dark:via-purple-950 dark:to-rose-950">
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-pink-200/20 rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute top-20 right-20 w-64 h-64 bg-purple-200/20 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-rose-200/20 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center space-y-6">
                <span class="inline-flex items-center gap-2 px-4 py-1 text-sm font-semibold rounded-full bg-pink-100 text-pink-600 dark:bg-pink-900/30 dark:text-pink-300 animate-pulse">
                    <span class="text-lg">🍰</span> Galeri Inspirasi
                </span>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-800 dark:text-white leading-tight">
                    Kreasi Manis dari <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-rose-500 to-purple-500">Komunitas</span>
                </h1>
                <p class="text-lg text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
                    Temukan foto-foto dessert terbaik dari para pembuat kue di seluruh Indonesia. Dapatkan inspirasi dan bagikan karya unggulanmu.
                </p>
                
                <!-- Quick Stats -->
                <div class="flex flex-wrap justify-center gap-6 mt-8">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 rounded-full bg-pink-100 dark:bg-pink-900/30 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $items->total() }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Foto Dessert</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $usersCount ?? 500 }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Kreator</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $likesCount ?? 2500 }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Suka</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="py-8 bg-white/80 dark:bg-slate-950/60 sticky top-0 z-40 border-b border-pink-100/60 dark:border-pink-900/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4 flex-1">
                    <div class="relative flex-1">
                        <input
                            name="search"
                            value="{{ request('search') }}"
                            type="text"
                            placeholder="Cari judul, deskripsi, atau kreator..."
                            class="w-full rounded-full border border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 px-4 py-2 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                        >
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-2.5 h-5 w-5 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <div class="hidden lg:flex items-center gap-2">
                        <a href="{{ route('gallery.index') }}" class="px-3 py-1 rounded-full text-sm {{ request('category') ? 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' : 'bg-pink-100 text-pink-600 dark:bg-pink-900/30 dark:text-pink-300' }}">Semua</a>
                        @foreach ($categories as $category)
                            <a href="{{ route('gallery.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                               class="px-3 py-1 rounded-full text-sm {{ request('category') === $category->slug ? 'bg-pink-100 text-pink-600 dark:bg-pink-900/30 dark:text-pink-300' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <select name="sort" class="text-sm rounded-full border border-pink-200 dark:border-pink-800 bg-white dark:bg-slate-900 px-3 py-2 focus:outline-none">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                        <option value="popular" @selected(request('sort') === 'popular')>Terpopuler</option>
                        <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
                    </select>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-pink-500 text-white px-4 py-2 text-sm font-semibold shadow hover:bg-pink-600 transition">Terapkan</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Featured Section -->
    @if (!empty($featuredGalleries) && $featuredGalleries->isNotEmpty())
    <section class="py-12 bg-gradient-to-br from-pink-50/50 to-purple-50/50 dark:from-pink-950/30 dark:to-purple-950/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                    Pilihan Editor
                </h2>
                <a href="#" class="text-sm font-medium text-pink-500 hover:text-pink-600">Lihat Semua</a>
            </div>
            
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($featuredGalleries as $item)
                    <a href="{{ route('gallery.show', $item->slug) }}" class="group relative overflow-hidden rounded-3xl border border-pink-100/60 dark:border-pink-800 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="aspect-[16/10] bg-slate-200">
                            <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-transparent p-6 flex flex-col justify-end">
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white text-xs font-semibold w-fit mb-3">Pilihan Editor</span>
                            <h2 class="text-2xl font-semibold text-white mb-1">{{ $item->title }}</h2>
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $item->author?->avatar_url ?? 'https://ui-avatars.com/api/?name=Guest&background=FBCFE8&color=831843' }}" alt="{{ $item->author->name }}" class="w-6 h-6 rounded-full border-2 border-white">
                                    <p class="text-sm text-slate-200">{{ $item->author->name }}</p>
                                </div>
                                <div class="flex items-center gap-1 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="text-sm">{{ $item->likes_count ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Gallery Grid -->
    <section class="py-12 bg-white/80 dark:bg-slate-950/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Semua Kiriman</h2>
                <span class="text-sm text-slate-500 dark:text-slate-300">{{ $items->total() }} foto dessert</span>
            </div>
            
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" id="gallery-grid">
                @forelse ($items as $item)
                    <div class="group relative overflow-hidden rounded-3xl border border-pink-100/60 dark:border-pink-800 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <a href="{{ route('gallery.show', $item->slug) }}" class="block">
                            <div class="aspect-[3/4] bg-slate-200">
                                <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/10 to-transparent p-4 flex flex-col justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <h3 class="text-white font-semibold">{{ $item->title }}</h3>
                                <div class="flex items-center justify-between mt-2">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $item->author?->avatar_url ?? 'https://ui-avatars.com/api/?name=Guest&background=FBCFE8&color=831843' }}" alt="{{ $item->author->name }}" class="w-6 h-6 rounded-full border-2 border-white">
                                        <p class="text-xs text-slate-200">{{ $item->author->name }}</p>
                                    </div>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/20 backdrop-blur-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        {{ $item->likes_count ?? 0 }} suka
                                    </span>
                                </div>
                            </div>
                        </a>
                        
                        <!-- Quick Actions -->
                        <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button class="w-10 h-10 rounded-full bg-white/90 dark:bg-slate-800/90 flex items-center justify-center shadow-md hover:bg-white dark:hover:bg-slate-800 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full flex flex-col items-center justify-center py-16">
                        <div class="w-24 h-24 rounded-full bg-pink-100 dark:bg-pink-900/30 flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-800 dark:text-white mb-2">Belum ada kiriman galeri</h3>
                        <p class="text-slate-600 dark:text-slate-300 mb-6 text-center max-w-md">Jadilah yang pertama membagikan dessert andalanmu dan inspirasi komunitas lainnya!</p>
                        <a href="#" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-600 transition-all duration-300 transform hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Bagikan Kreasimu
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Enhanced Pagination -->
            <div class="mt-12 flex justify-center">
                <div class="flex items-center gap-2">
                    <button class="w-10 h-10 rounded-full border border-pink-200 dark:border-pink-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    
                    <button class="w-10 h-10 rounded-full bg-pink-500 text-white flex items-center justify-center font-medium">1</button>
                    <button class="w-10 h-10 rounded-full border border-pink-200 dark:border-pink-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-colors">2</button>
                    <button class="w-10 h-10 rounded-full border border-pink-200 dark:border-pink-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-colors">3</button>
                    <span class="px-2 text-slate-500 dark:text-slate-400">...</span>
                    <button class="w-10 h-10 rounded-full border border-pink-200 dark:border-pink-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-colors">10</button>
                    
                    <button class="w-10 h-10 rounded-full border border-pink-200 dark:border-pink-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Upload CTA Section -->
    <section class="py-16 bg-gradient-to-br from-pink-50 to-purple-50 dark:from-pink-950 dark:to-purple-950">
        @php
            $uploadUrl = Route::has('gallery.create')
                ? route('gallery.create')
                : (auth()->check()
                    ? (Route::has('dashboard') ? route('dashboard') : '#')
                    : (Route::has('register') ? route('register') : '#'));

            $uploadTooltip = Route::has('gallery.create')
                ? null
                : (auth()->check() ? 'Halaman unggah belum tersedia, arahkan ke dashboard.' : 'Daftar terlebih dahulu untuk mengunggah foto.');

            $learnUrl = Route::has('about') ? route('about') : '#';
        @endphp

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-xl p-8 md:p-12">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-pink-500 to-purple-500 flex items-center justify-center mx-auto mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-slate-800 dark:text-white mb-4">Bagikan Kreasi Dessertmu</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300 mb-8">Bergabunglah dengan komunitas pecinta dessert dan bagikan karya terbaikmu kepada ribuan orang di seluruh Indonesia.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ $uploadUrl }}" @if($uploadTooltip) title="{{ $uploadTooltip }}" @endif class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-pink-500 via-rose-500 to-purple-500 text-white font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 {{ $uploadUrl === '#' ? 'cursor-not-allowed opacity-80' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Unggah Foto
                    </a>
                    <a href="{{ $learnUrl }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 dark:border-pink-800 dark:text-pink-300 dark:hover:bg-pink-900/20 transition-colors {{ $learnUrl === '#' ? 'cursor-not-allowed opacity-80' : '' }}">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle filter panel
        const filterToggle = document.getElementById('filter-toggle');
        const filterPanel = document.getElementById('filter-panel');
        
        filterToggle.addEventListener('click', function() {
            filterPanel.classList.toggle('hidden');
        });
        
        // Add animation to gallery items on scroll
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('#gallery-grid > div').forEach(function(item) {
            observer.observe(item);
        });
    });
</script>
@endpush

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade-in {
        animation: fade-in 0.6s ease-out forwards;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #ec4899, #a855f7);
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #db2777, #9333ea);
    }
</style>
@endpush