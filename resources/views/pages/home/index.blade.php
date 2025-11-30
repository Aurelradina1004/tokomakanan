@extends('layouts.site')

@php use Illuminate\Support\Facades\Storage; @endphp

@section('content')
    <!-- Hero Section with Feminine Design -->
    <section class="relative overflow-hidden">
        <!-- Animated Background with Feminine Touches -->
        <div class="absolute inset-0 bg-gradient-to-br from-pink-50/90 via-rose-50 to-white dark:from-pink-950 dark:via-rose-950 dark:to-slate-900">
            <div class="absolute top-0 left-0 w-96 h-96 bg-pink-200/20 rounded-full filter blur-3xl animate-pulse"></div>
            <div class="absolute top-20 right-20 w-64 h-64 bg-purple-200/20 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-rose-200/20 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-20 left-20 w-80 h-80 bg-amber-200/20 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 3s;"></div>
            
            <!-- Decorative Elements -->
            <div class="absolute top-10 left-10 opacity-20">
                <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50 5C61.0457 5 70 13.9543 70 25V50C70 61.0457 61.0457 70 50 70C38.9543 70 30 61.0457 30 50V25C30 13.9543 38.9543 5 50 5Z" fill="url(#paint0_linear)"/>
                    <path d="M20 50C20 61.0457 28.9543 70 40 70H60C71.0457 70 80 61.0457 80 50C80 38.9543 71.0457 30 60 30H40C28.9543 30 20 38.9543 20 50Z" fill="url(#paint1_linear)"/>
                    <defs>
                        <linearGradient id="paint0_linear" x1="30" y1="5" x2="70" y2="70" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#F9A8D4"/>
                            <stop offset="1" stop-color="#FBCFE8"/>
                        </linearGradient>
                        <linearGradient id="paint1_linear" x1="20" y1="30" x2="80" y2="70" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#F9A8D4"/>
                            <stop offset="1" stop-color="#FBCFE8"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            
            <div class="absolute bottom-10 right-10 opacity-20">
                <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M60 10C74.3594 10 86.875 22.5156 86.875 36.875V60C86.875 74.3594 74.3594 86.875 60 86.875C45.6406 86.875 33.125 74.3594 33.125 60V36.875C33.125 22.5156 45.6406 10 60 10Z" fill="url(#paint2_linear)"/>
                    <path d="M25 60C25 74.3594 37.5156 86.875 51.875 86.875H68.125C82.4844 86.875 95 74.3594 95 60C95 45.6406 82.4844 33.125 68.125 33.125H51.875C37.5156 33.125 25 45.6406 25 60Z" fill="url(#paint3_linear)"/>
                    <defs>
                        <linearGradient id="paint2_linear" x1="33.125" y1="10" x2="86.875" y2="86.875" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#E879F9"/>
                            <stop offset="1" stop-color="#F0ABFC"/>
                        </linearGradient>
                        <linearGradient id="paint3_linear" x1="25" y1="33.125" x2="95" y2="86.875" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#E879F9"/>
                            <stop offset="1" stop-color="#F0ABFC"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-[1.2fr,1fr] gap-12 items-center">
                <div class="space-y-6 animate-fade-in">
                    <span class="inline-flex items-center gap-2 px-4 py-1 text-sm font-semibold rounded-full bg-pink-100 text-pink-600 dark:bg-pink-900/30 dark:text-pink-300 animate-pulse">
                        <span class="text-lg">🍓</span> Selamat datang di Dapur Manis
                    </span>
                    <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-800 dark:text-white leading-tight">
                        Temukan Inspirasi Dessert, <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-rose-500 to-purple-500">Kolaborasi dengan Komunitas Manis!</span>
                    </h1>
                    <p class="text-lg text-slate-600 dark:text-slate-300">
                        Jelajahi resep terbaru, simpan favoritmu, dan bagikan kreasi terbaik bersama pecinta dessert di seluruh Indonesia.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('recipes.index') }}" class="group inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-pink-500 to-rose-500 text-white font-semibold shadow-lg shadow-pink-200/50 hover:shadow-xl hover:from-pink-600 hover:to-rose-600 transition-all duration-300 transform hover:-translate-y-1">
                            Mulai Jelajah Resep
                            <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </a>
                        <a href="{{ route('gallery.index') }}" class="group inline-flex items-center gap-2 px-6 py-3 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 transition dark:border-pink-800 dark:text-pink-300 hover:shadow-md">
                            Lihat Galeri
                            <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                        </a>
                    </div>
                    
                    <!-- Social Proof -->
                    <div class="flex items-center gap-6 pt-4">
                        <div class="flex -space-x-2">
                            @foreach ($communityMembers ?? [] as $member)
                                <img class="w-8 h-8 rounded-full border-2 border-white dark:border-slate-900" src="{{ $member->avatar_url }}" alt="{{ $member->name }}">
                            @endforeach
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            <span class="font-semibold">5000+</span> anggota aktif
                        </p>
                    </div>
                </div>
                
                <div class="relative animate-float">
                    <div class="absolute -top-10 -left-6 w-32 h-32 bg-pink-200/70 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute -bottom-12 -right-6 w-40 h-40 bg-purple-200/70 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
                    <div class="relative bg-white dark:bg-slate-900 rounded-[32px] shadow-xl shadow-pink-100/60 dark:shadow-black/30 overflow-hidden transform hover:scale-105 transition-transform duration-500">
                        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80" alt="Dessert" class="w-full h-full object-cover" />
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/70 to-transparent">
                            <p class="text-white font-semibold">Resep Spesial Minggu Ini</p>
                            <p class="text-white/80 text-sm">Chocolate Lava Cake</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Statistics Section with Feminine Touch -->
            <div class="mt-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="group rounded-2xl border border-pink-100/80 bg-white dark:border-pink-800 dark:bg-slate-900 p-5 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Resep Publik</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total_recipes']) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-300">+{{ $stats['new_recipes_week'] }} minggu ini</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-pink-100 dark:bg-pink-900/30 flex items-center justify-center text-pink-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="group rounded-2xl border border-pink-100/80 bg-white dark:border-pink-800 dark:bg-slate-900 p-5 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Member</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total_members']) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-300">Bergabung dan berbagi</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-purple-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="group rounded-2xl border border-pink-100/80 bg-white dark:border-pink-800 dark:bg-slate-900 p-5 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Inspirasi Galeri</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['community_creations']) }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-300">Kreasi komunitas</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center text-rose-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="group rounded-2xl border border-pink-100/80 bg-white dark:border-pink-800 dark:bg-slate-900 p-5 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Event Mendatang</p>
                            <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">12 Nov</p>
                            <p class="text-xs text-slate-500 dark:text-slate-300">Live Demo Cooking</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-amber-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Recipe Section with Feminine Touch -->
    <section class="py-16 bg-gradient-to-br from-pink-50 to-purple-50 dark:from-pink-950 dark:to-purple-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Resep Pilihan Editor</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Resep terbaik minggu ini yang telah kami kurasi khusus untuk Anda</p>
                </div>
                <a href="{{ route('recipes.index') }}" class="text-sm font-semibold text-pink-500 hover:text-pink-600 flex items-center gap-1">
                    Lihat semua
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            
            @if(isset($featuredRecipe))
            <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-xl overflow-hidden">
                <div class="lg:flex">
                    <div class="lg:w-1/2">
                        <div class="h-64 lg:h-full">
                            @if ($featuredRecipe->cover_image_path)
                                <img src="{{ Storage::url($featuredRecipe->cover_image_path) }}" alt="{{ $featuredRecipe->title }}" class="w-full h-full object-cover" />
                            @endif
                        </div>
                    </div>
                    <div class="p-8 lg:w-1/2">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-pink-100 to-purple-100 text-pink-800 dark:from-pink-900/30 dark:to-purple-900/30 dark:text-pink-400">
                                Pilihan Editor
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                4.9
                            </span>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-3">{{ $featuredRecipe->title }}</h3>
                        <p class="text-slate-600 dark:text-slate-300 mb-6">{{ $featuredRecipe->summary }}</p>
                        
                        <div class="flex items-center gap-6 mb-6 text-sm text-slate-500 dark:text-slate-400">
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $featuredRecipe->total_time_minutes ?? '—' }} menit
                            </div>
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                {{ ucfirst($featuredRecipe->difficulty) }}
                            </div>
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                {{ $featuredRecipe->servings ?? '—' }} porsi
                            </div>
                        </div>
                        
                        <div class="flex gap-3">
                            <a href="{{ route('recipes.show', $featuredRecipe->slug) }}" class="px-6 py-3 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-600 transition-colors">
                                Lihat Resep
                            </a>
                            <button class="px-6 py-3 rounded-full border border-pink-200 dark:border-pink-800 text-pink-500 dark:text-pink-300 font-semibold hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-colors">
                                Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Latest Recipes Section with Feminine Touch -->
    <section class="py-16 bg-white/60 dark:bg-slate-900/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Resep Terbaru</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Temukan kreasi dessert terbaru dari komunitas kami</p>
                </div>
                <a href="{{ route('recipes.index') }}" class="text-sm font-semibold text-pink-500 hover:text-pink-600 flex items-center gap-1">
                    Lihat semua
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($latestRecipes as $recipe)
                    <article class="group bg-white dark:bg-slate-900 rounded-2xl border border-pink-100/60 dark:border-pink-800 shadow-sm overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <a href="{{ route('recipes.show', $recipe->slug) }}" class="block">
                            <div class="aspect-[4/3] bg-gradient-to-br from-pink-100 to-purple-100 relative overflow-hidden">
                                @if ($recipe->cover_image_path)
                                    <img src="{{ Storage::url($recipe->cover_image_path) }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                @endif
                                <div class="absolute top-3 right-3">
                                    <button class="w-10 h-10 rounded-full bg-white/90 dark:bg-slate-800/90 flex items-center justify-center shadow-md hover:bg-white dark:hover:bg-slate-800 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="p-5 space-y-3">
                                <div class="flex items-center gap-2 text-xs uppercase tracking-wide text-pink-500">
                                    <span>{{ ucfirst($recipe->difficulty) }}</span>
                                    <span>•</span>
                                    <span>{{ $recipe->total_time_minutes ?? '—' }} menit</span>
                                    <span>•</span>
                                    <span>{{ $recipe->servings ?? '—' }} porsi</span>
                                </div>
                                <h3 class="text-lg font-semibold text-slate-800 dark:text-white line-clamp-1">{{ $recipe->title }}</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-300 line-clamp-2">{{ $recipe->summary }}</p>
                                <div class="flex items-center justify-between pt-2">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $recipe->author?->avatar_url ?? 'https://ui-avatars.com/api/?name=Guest&background=FBCFE8&color=831843' }}" alt="{{ $recipe->author->name ?? 'Kreator resep' }}" class="w-6 h-6 rounded-full">
                                        <span class="text-xs text-slate-600 dark:text-slate-400">{{ $recipe->author->name ?? 'Anonymous' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        {{ $recipe->views_count ?? '0' }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="col-span-full text-slate-500 dark:text-slate-300">Belum ada resep dipublikasi.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Popular Categories Section with Feminine Touch -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Kategori Populer</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Jelajahi resep berdasarkan kategori favorit Anda</p>
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($popularCategories as $category)
                    <a href="{{ route('recipes.index', ['category' => $category->slug]) }}" class="group flex items-center gap-4 p-5 rounded-2xl border border-pink-100/70 dark:border-pink-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <span class="flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-pink-100 to-purple-100 text-2xl group-hover:scale-110 transition-transform">
                            {{ $category->icon_path ?? '🍰' }}
                        </span>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white group-hover:text-pink-500 transition">{{ $category->name }}</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-300">{{ $category->recipes_count }} resep tematik</p>
                        </div>
                        <span aria-hidden="true" class="ml-auto text-slate-300 group-hover:text-pink-400 transition-transform group-hover:translate-x-1">→</span>
                    </a>
                @empty
                    <div class="col-span-full text-slate-500 dark:text-slate-300">Belum ada kategori aktif.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Gallery Inspiration Section with Feminine Touch -->
    <!-- <section class="py-16 bg-gradient-to-br from-pink-50 to-purple-50 dark:from-pink-950 dark:to-purple-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Galeri Inspirasi</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Dapatkan inspirasi dari kreasi dessert anggota komunitas</p>
                </div>
                <a href="{{ route('gallery.index') }}" class="text-sm font-semibold text-pink-500 hover:text-pink-600 flex items-center gap-1">
                    Lihat semua
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($galleryItems as $item)
                    <a href="{{ route('gallery.show', $item->slug) }}" class="group relative overflow-hidden rounded-3xl border border-pink-100/60 dark:border-pink-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="aspect-[3/4] bg-slate-200">
                            <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/10 to-transparent p-4 flex flex-col justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <h3 class="text-white font-semibold line-clamp-2">{{ $item->title }}</h3>
                            <p class="text-sm text-slate-200">oleh {{ $item->author->name }}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <button class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </button>
                                <button class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m9.032 4.026a9.001 9.001 0 01-7.432 0m9.032-4.026A9.001 9.001 0 0112 3c-4.474 0-8.268 2.943-9.543 7a9.001 9.001 0 009.543 7c4.474 0 8.268-2.943 9.543-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-slate-500 dark:text-slate-300">Belum ada kiriman galeri.</div>
                @endforelse
            </div>
        </div>
    </section> -->

    <!-- Testimonials Section with Feminine Touch -->
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Apa Kata Anggota Kami</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Pengalaman mereka bergabung dengan komunitas Dapur Manis</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                <div class="bg-gradient-to-br from-pink-50 to-purple-50 dark:from-pink-950/30 dark:to-purple-950/30 rounded-2xl p-6 border border-pink-100/60 dark:border-pink-800 shadow-sm">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="text-slate-700 dark:text-slate-300 mb-4">"Saya menemukan begitu banyak inspirasi dessert di sini. Resepnya mudah diikuti dan hasilnya selalu memuaskan!"</p>
                    <div class="flex items-center gap-3">
                        <img src="{{ $testimonials[0]->user->avatar_url ?? 'https://ui-avatars.com/api/?name=Sarah+Putri&background=FBCFE8&color=831843' }}" alt="{{ $testimonials[0]->user->name ?? 'Member' }}" class="w-10 h-10 rounded-full">
                        <div>
                            <p class="font-semibold text-slate-800 dark:text-white">{{ $testimonials[0]->user->name ?? 'Sarah Putri' }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $testimonials[0]->meta['member_since'] ?? 'Anggota sejak 2022' }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-pink-50 to-purple-50 dark:from-pink-950/30 dark:to-purple-950/30 rounded-2xl p-6 border border-pink-100/60 dark:border-pink-800 shadow-sm">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="text-slate-700 dark:text-slate-300 mb-4">"Komunitasnya sangat supportif! Saya bisa berbagi kreasi saya dan mendapatkan feedback positif dari anggota lain."</p>
                    <div class="flex items-center gap-3">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="User" class="w-10 h-10 rounded-full">
                        <div>
                            <p class="font-semibold text-slate-800 dark:text-white">Rizki Ahmad</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Anggota sejak 2021</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-pink-50 to-purple-50 dark:from-pink-950/30 dark:to-purple-950/30 rounded-2xl p-6 border border-pink-100/60 dark:border-pink-800 shadow-sm">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-400" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="text-slate-700 dark:text-slate-300 mb-4">"Event cooking class yang diadakan komunitas sangat membantu saya meningkatkan skill membuat dessert."</p>
                    <div class="flex items-center gap-3">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=100&q=80" alt="User" class="w-10 h-10 rounded-full">
                        <div>
                            <p class="font-semibold text-slate-800 dark:text-white">Maya Sari</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Anggota sejak 2023</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section with Feminine Touch -->
    <section class="py-16 bg-gradient-to-br from-pink-500 via-rose-500 to-purple-500">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Dapatkan Resep Eksklusif Setiap Minggu</h2>
            <p class="text-white/90 mb-8">Bergabunglah dengan newsletter kami untuk mendapatkan resep terbaru, tips, dan penawaran khusus langsung di inbox Anda.</p>
            <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                <input type="email" placeholder="Email Anda" class="flex-1 px-5 py-3 rounded-full focus:outline-none focus:ring-2 focus:ring-white/50">
                <button type="submit" class="px-8 py-3 rounded-full bg-white text-pink-500 font-semibold hover:bg-slate-100 transition-colors">
                    Berlangganan
                </button>
            </form>
            <p class="text-white/70 text-sm mt-4">Kami menghargai privasi Anda. Berhenti berlangganan kapan saja.</p>
        </div>
    </section>

    <!-- Community Join Section with Feminine Touch -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-semibold text-slate-800 dark:text-white">Bergabung dengan Komunitas</h2>
            <p class="mt-4 text-lg text-slate-500 dark:text-slate-300">
                Daftar sebagai member untuk menyimpan resep favoritmu, memberikan ulasan, dan memamerkan dessert spesialmu ke seluruh Indonesia.
            </p>
            <div class="mt-8 flex justify-center gap-4">
                <a href="{{ route('register') }}" class="group inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold shadow-lg shadow-pink-200/40 hover:from-pink-600 hover:to-purple-600 transition-all duration-300 transform hover:-translate-y-1">
                    Gabung Member
                    <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </a>
                <a href="{{ route('login') }}" class="group inline-flex items-center gap-2 px-6 py-3 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 transition dark:border-pink-800 dark:text-pink-300">
                    Masuk
                    <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </a>
            </div>
            
            <!-- App Download -->
            <div class="mt-12">
                <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Unduh aplikasi mobile kami</p>
                <div class="flex justify-center gap-4">
                    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                        </svg>
                        <div class="text-left">
                            <p class="text-xs text-slate-500 dark:text-slate-400">Download on the</p>
                            <p class="text-sm font-semibold text-slate-800 dark:text-white">App Store</p>
                        </div>
                    </a>
                    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3,20.5V3.5C3,2.91 3.34,2.39 3.84,2.15L13.69,12L3.84,21.85C3.34,21.61 3,21.09 3,20.5M16.81,15.12L6.05,21.34L14.54,12.85L16.81,15.12M20.16,10.81C20.5,11.08 20.75,11.5 20.75,12C20.75,12.5 20.53,12.9 20.18,13.18L17.89,14.5L15.39,12L17.89,9.5L20.16,10.81M6.05,2.66L16.81,8.88L14.54,11.15L6.05,2.66Z"/>
                        </svg>
                        <div class="text-left">
                            <p class="text-xs text-slate-500 dark:text-slate-400">Get it on</p>
                            <p class="text-sm font-semibold text-slate-800 dark:text-white">Google Play</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    
    .animate-fade-in {
        animation: fade-in 0.8s ease-out;
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .line-clamp-1 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
    }
    
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
</style>
@endpush