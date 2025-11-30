@extends('layouts.site')

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $ingredients = collect(preg_split('/\r\n|\r|\n/', (string) $recipe->ingredients, -1, PREG_SPLIT_NO_EMPTY));
    $instructions = collect(preg_split('/\r\n|\r|\n/', (string) $recipe->instructions, -1, PREG_SPLIT_NO_EMPTY));
    $equipment = isset($recipe->equipment) ? collect(preg_split('/\r\n|\r|\n/', (string) $recipe->equipment, -1, PREG_SPLIT_NO_EMPTY)) : collect([]);

    $difficultyLabels = [
        'easy' => 'Mudah',
        'medium' => 'Menengah',
        'hard' => 'Sulit',
    ];

    $difficultyText = $difficultyLabels[$recipe->difficulty] ?? Str::title($recipe->difficulty);
@endphp

@section('content')
    <!-- Recipe Hero Section -->
    <section class="relative bg-gradient-to-br from-rose-100 via-white to-white dark:from-slate-900 dark:via-slate-950 dark:to-slate-950">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 dark:bg-emerald-900/40 dark:border-emerald-700 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-200 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            <!-- Recipe Header with Actions -->
            <div class="flex flex-col lg:flex-row gap-8 items-start">
                <div class="flex-1 space-y-6">
                    <div class="space-y-4">
                        <!-- Categories -->
                        <div class="flex flex-wrap gap-2">
                            @foreach ($recipe->categories as $category)
                                <a href="{{ route('recipes.index', ['category' => $category->slug]) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-rose-500/10 text-rose-600 hover:bg-rose-500/20 transition-colors">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                        
                        <!-- Title and Summary -->
                        <h1 class="text-4xl font-bold text-slate-900 dark:text-white">{{ $recipe->title }}</h1>
                        @if ($recipe->summary)
                            <p class="text-lg text-slate-600 dark:text-slate-300">{{ $recipe->summary }}</p>
                        @endif
                        
                        <!-- Quick Stats -->
                        <div class="flex flex-wrap gap-4 text-sm text-slate-600 dark:text-slate-300">
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $recipe->total_time_minutes ?? '—' }} menit
                            </div>
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                {{ $difficultyText }}
                            </div>
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                {{ $recipe->servings }} porsi
                            </div>
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                {{ number_format($recipe->average_rating, 1) }} ({{ $recipe->reviews_count }} ulasan)
                            </div>
                            <div class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                {{ $recipe->saves_count ?? 0 }} disimpan
                            </div>
                        </div>
                    </div>

                    <!-- Recipe Actions -->
                    <div class="flex flex-wrap gap-3">
                        @auth
                            @php
                                $saved = auth()->user()->savedRecipes->contains($recipe->id);
                            @endphp
                            <form action="{{ $saved ? route('recipes.unsave', $recipe) : route('recipes.save', $recipe) }}" method="POST" class="inline">
                                @csrf
                                @if ($saved)
                                    @method('DELETE')
                                @endif
                                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-full {{ $saved ? 'bg-slate-200 text-slate-700 hover:bg-slate-300' : 'bg-rose-500 text-white hover:bg-rose-600' }} font-semibold shadow-lg shadow-rose-200/60 transition-all duration-300 transform hover:-translate-y-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $saved ? 'Hapus dari Favorit' : 'Simpan Resep' }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-rose-500 text-white font-semibold shadow-lg shadow-rose-200/60 hover:bg-rose-600 transition-all duration-300 transform hover:-translate-y-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                </svg>
                                Simpan Resep
                            </a>
                        @endauth
                        
                        <!-- Share Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="inline-flex items-center gap-2 px-5 py-3 rounded-full border border-rose-200 text-rose-500 hover:bg-rose-50 transition-all duration-300 transform hover:-translate-y-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m9.032 4.026a9.001 9.001 0 01-7.432 0m9.032-4.026A9.001 9.001 0 0112 3c-4.474 0-8.268 2.943-9.543 7a9.001 9.001 0 009.543 7c4.474 0 8.268-2.943 9.543-7z" />
                                </svg>
                                Bagikan
                            </button>
                            
                            <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-90" class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white dark:bg-slate-800 ring-1 ring-black ring-opacity-5 z-10">
                                <div class="py-1">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                        Facebook
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($recipe->title) }}&url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                        </svg>
                                        Twitter
                                    </a>
                                    <a href="https://pinterest.com/pin/create/button/?url={{ urlencode(request()->fullUrl()) }}&description={{ urlencode($recipe->title) }}&media={{ urlencode(Storage::url($recipe->cover_image_path)) }}" target="_blank" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 0c-6.627 0-12 5.372-12 12 0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146 1.124.347 2.317.535 3.554.535 6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z"/>
                                        </svg>
                                        Pinterest
                                    </a>
                                    <button @click="navigator.clipboard.writeText('{{ request()->fullUrl() }}'); open = false" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        Salin Link
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Print Button -->
                        <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-3 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 transition-all duration-300 transform hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak
                        </button>
                    </div>
                </div>

                <!-- Recipe Image Card -->
                <aside class="lg:w-80 space-y-6">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-rose-100/60 dark:border-slate-800 shadow-xl overflow-hidden">
                        <div class="relative">
                            <div class="aspect-[4/5] bg-gradient-to-br from-rose-200 to-amber-200">
                                @if ($recipe->cover_image_path)
                                    <img src="{{ Storage::url($recipe->cover_image_path) }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover" />
                                @endif
                            </div>
                            <div class="absolute top-4 right-4 bg-white/90 dark:bg-slate-900/80 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-amber-500 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                {{ number_format($recipe->average_rating, 1) }}
                            </div>
                            
                            <!-- Video Play Button (if video exists) -->
                            @if ($recipe->video_url)
                                <a href="{{ $recipe->video_url }}" target="_blank" class="absolute inset-0 flex items-center justify-center group">
                                    <div class="w-16 h-16 rounded-full bg-white/90 dark:bg-slate-900/80 backdrop-blur-sm flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-rose-500 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </a>
                            @endif
                        </div>

                        <div class="p-6 space-y-4">
                            <!-- Recipe Stats -->
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div class="space-y-1">
                                    <p class="text-slate-500 dark:text-slate-400">Waktu Persiapan</p>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $recipe->prep_time_minutes ?? '—' }} menit</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-slate-500 dark:text-slate-400">Waktu Memasak</p>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $recipe->cook_time_minutes ?? '—' }} menit</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-slate-500 dark:text-slate-400">Total Durasi</p>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $recipe->total_time_minutes ?? '—' }} menit</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-slate-500 dark:text-slate-400">Porsi</p>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $recipe->servings }} orang</p>
                                </div>
                            </div>
                            
                            <!-- Difficulty Badge -->
                            <div class="flex items-center justify-between pt-2 border-t border-rose-100/60 dark:border-slate-800">
                                <span class="text-sm text-slate-500 dark:text-slate-400">Kesulitan</span>
                                @include('pages.recipes.partials.difficulty-badge', [
                                    'difficulty' => $recipe->difficulty,
                                    'variant' => 'badge'
                                ])
                            </div>
                            
                            <!-- Author Info -->
                            <div class="flex items-center gap-3 pt-2 border-t border-rose-100/60 dark:border-slate-800">
                                <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-rose-100/80 dark:ring-slate-700/60">
                                    <img src="{{ $recipe->author?->avatar_url ?? 'https://ui-avatars.com/api/?name=Guest&background=FBCFE8&color=831843' }}" alt="{{ $recipe->author->name ?? 'Pembuat Resep' }}" class="w-full h-full object-cover" loading="lazy">
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $recipe->author->name ?? 'Pembuat Resep' }}</p>
                                    <p class="text-xs text-slate-400">Pembuat Resep</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Nutrition Info (if available) -->
                    @if ($recipe->nutrition_info)
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-rose-100/60 dark:border-slate-800 shadow-xl overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-4">Informasi Nutrisi</h3>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                @foreach (json_decode($recipe->nutrition_info, true) as $key => $value)
                                    @php
                                        $nutritionLabels = [
                                            'calories' => 'Kalori',
                                            'protein' => 'Protein',
                                            'fat' => 'Lemak',
                                            'carbs' => 'Karbohidrat',
                                            'sugar' => 'Gula',
                                            'fiber' => 'Serat',
                                            'sodium' => 'Natrium',
                                        ];
                                        $label = $nutritionLabels[$key] ?? Str::title(str_replace('_', ' ', $key));
                                    @endphp
                                    <div class="space-y-1">
                                        <p class="text-slate-500 dark:text-slate-400">{{ $label }}</p>
                                        <p class="font-semibold text-slate-800 dark:text-white">{{ $value }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    <!-- Recipe Content Navigation -->
    <section class="sticky top-0 z-40 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-rose-100/60 dark:border-slate-800 shadow-sm print:hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex space-x-8 overflow-x-auto py-4 text-sm">
                <a href="#ingredients" class="text-rose-500 font-medium whitespace-nowrap">Bahan-bahan</a>
                <a href="#equipment" class="text-slate-600 dark:text-slate-300 hover:text-rose-500 font-medium whitespace-nowrap">Peralatan</a>
                <a href="#instructions" class="text-slate-600 dark:text-slate-300 hover:text-rose-500 font-medium whitespace-nowrap">Langkah-langkah</a>
                <a href="#tips" class="text-slate-600 dark:text-slate-300 hover:text-rose-500 font-medium whitespace-nowrap">Tips & Trik</a>
                <a href="#reviews" class="text-slate-600 dark:text-slate-300 hover:text-rose-500 font-medium whitespace-nowrap">Ulasan</a>
            </nav>
        </div>
    </section>

    <!-- Recipe Content -->
    <section class="py-16 bg-white dark:bg-slate-950">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-10">
                <!-- Ingredients Section -->
                <div id="ingredients" class="lg:col-span-1">
                    <div class="sticky top-24 space-y-6">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-rose-100/60 dark:border-slate-800 shadow-sm p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-xl font-semibold text-slate-800 dark:text-white">Bahan-bahan</h2>
                                <!-- Serving Size Adjuster -->
                                <div x-data="{ servings: {{ $recipe->servings }}, originalServings: {{ $recipe->servings }} }" class="flex items-center gap-2">
                                    <button @click="servings = Math.max(1, servings - 1)" class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 hover:bg-rose-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                        </svg>
                                    </button>
                                    <span class="w-8 text-center font-semibold" x-text="servings"></span>
                                    <button @click="servings = servings + 1" class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 hover:bg-rose-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            
                            <ul class="space-y-3 text-sm text-slate-600 dark:text-slate-300">
                                @forelse ($ingredients as $ingredient)
                                    <li class="flex items-start gap-3 group" x-data="{ currentText: '{{ $ingredient }}' }" x-init="currentText = adjustQuantity('{{ $ingredient }}', 1)">
                                        <input type="checkbox" class="mt-1 w-4 h-4 text-rose-500 border-slate-300 rounded focus:ring-rose-500">
                                        <span
                                            x-text="currentText"
                                            x-effect="currentText = adjustQuantity('{{ $ingredient }}', servings / originalServings)"
                                            class="group-hover:text-slate-800 dark:group-hover:text-white transition-colors"
                                        ></span>
                                    </li>
                                @empty
                                    <li>Detail bahan belum tersedia.</li>
                                @endforelse
                            </ul>
                            
                            <div class="mt-6 pt-4 border-t border-rose-100/60 dark:border-slate-800">
                                <button onclick="window.print()" class="w-full inline-flex justify-center items-center gap-2 px-4 py-2 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                    Cetak Daftar Belanja
                                </button>
                            </div>
                        </div>
                        
                        <!-- Equipment Section (if available) -->
                        @if ($equipment->isNotEmpty())
                        <div id="equipment" class="bg-white dark:bg-slate-900 rounded-2xl border border-rose-100/60 dark:border-slate-800 shadow-sm p-6">
                            <h2 class="text-xl font-semibold text-slate-800 dark:text-white mb-4">Peralatan</h2>
                            <ul class="space-y-3 text-sm text-slate-600 dark:text-slate-300">
                                @foreach ($equipment as $item)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-1 text-rose-500">•</span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Instructions Section -->
                <div id="instructions" class="lg:col-span-2 space-y-8">
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-rose-100/60 dark:border-slate-800 shadow-sm p-6">
                        <h2 class="text-xl font-semibold text-slate-800 dark:text-white mb-6">Langkah-langkah</h2>
                        
                        <div x-data="{ currentStep: 1, totalSteps: {{ $instructions->count() }} }" class="space-y-6">
                            <!-- Step Progress -->
                            <div class="mb-6">
                                <div class="flex items-center justify-between text-sm text-slate-500 dark:text-slate-400 mb-2">
                                    <span>Progres Memasak</span>
                                    <span><span x-text="currentStep"></span> / <span x-text="totalSteps"></span></span>
                                </div>
                                <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2">
                                    <div class="bg-rose-500 h-2 rounded-full transition-all duration-300" :style="`width: ${(currentStep / totalSteps) * 100}%`"></div>
                                </div>
                            </div>
                            
                            <!-- Step Navigation -->
                            <div class="flex justify-between mb-6">
                                <button @click="currentStep = Math.max(1, currentStep - 1)" :disabled="currentStep === 1" class="px-4 py-2 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                    Sebelumnya
                                </button>
                                <button @click="currentStep = Math.min(totalSteps, currentStep + 1)" :disabled="currentStep === totalSteps" class="px-4 py-2 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                    Selanjutnya
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                            
                            <!-- Steps -->
                            <div class="space-y-6">
                                @forelse ($instructions as $index => $step)
                                    <div
                                        x-show="currentStep === {{ $index + 1 }} || currentStep === 'all'"
                                        x-transition:enter="transition ease-out duration-300"
                                        x-transition:enter-start="opacity-0 transform translate-x-4"
                                        x-transition:enter-end="opacity-100 transform translate-x-0"
                                        x-transition:leave="transition ease-in duration-200"
                                        x-transition:leave-start="opacity-100 transform translate-x-0"
                                        x-transition:leave-end="opacity-0 transform -translate-x-4"
                                        class="flex gap-4"
                                    >
                                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-rose-500 text-white flex items-center justify-center font-semibold">{{ $index + 1 }}</div>
                                        <div class="flex-1">
                                            <p class="text-slate-600 dark:text-slate-300">{{ $step }}</p>
                                            <button @click="startTimer({{ $index + 1 }})" class="mt-3 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 text-amber-700 hover:bg-amber-200 transition-colors text-xs">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Setel Pengingat
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <li>Langkah pembuatan belum tersedia.</li>
                                @endforelse
                            </div>

                            <!-- All Steps Toggle -->
                            <div class="pt-4 border-t border-rose-100/60 dark:border-slate-800">
                                <button @click="currentStep = currentStep === 'all' ? 1 : 'all'" class="text-sm text-rose-500 hover:text-rose-600 font-medium">
                                    <span x-show="currentStep !== 'all'">Tampilkan semua langkah</span>
                                    <span x-show="currentStep === 'all'">Tampilkan satu per satu</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tips Section -->
                    @if ($recipe->tips)
                    <div id="tips" class="bg-gradient-to-br from-amber-50 to-rose-50 dark:from-slate-800 dark:to-slate-900 rounded-2xl border border-amber-100/60 dark:border-slate-800 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-3 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                            Tips & Trik
                        </h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300">{{ $recipe->tips }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="py-16 bg-white dark:bg-slate-950">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Ulasan Pengguna</h2>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-amber-500 font-semibold">★ {{ number_format($recipe->average_rating, 1) }}</span>
                        <span class="text-sm text-slate-500 dark:text-slate-300">({{ $recipe->reviews_count }} ulasan)</span>
                    </div>
                    @auth
                        <button onclick="document.getElementById('review-form').scrollIntoView({behavior: 'smooth'})" class="px-4 py-2 rounded-full bg-rose-500 text-white text-sm font-medium hover:bg-rose-600 transition-colors">
                            Tulis Ulasan
                        </button>
                    @else
                        <a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" class="px-4 py-2 rounded-full bg-rose-500 text-white text-sm font-medium hover:bg-rose-600 transition-colors">
                            Masuk untuk menulis ulasan
                        </a>
                    @endauth
                </div>
            </div>
            
            @php
                $currentUserId = auth()->id();
                $reviewsQuery = $recipe->reviews()->with('author')->latest();

                if ($currentUserId) {
                    $reviewsQuery->where(function ($query) use ($currentUserId) {
                        $query->where('is_public', true)
                            ->orWhere('user_id', $currentUserId);
                    });
                } else {
                    $reviewsQuery->where('is_public', true);
                }

                $reviews = $reviewsQuery->paginate(5);
            @endphp

            <!-- Rating Breakdown & Reviews -->
            <div class="grid lg:grid-cols-3 gap-8 mb-8">
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-rose-100/60 dark:border-slate-800 shadow-sm p-6">
                        @if ($recipe->reviews_count > 0)
                            <div class="text-center mb-4">
                                <div class="text-4xl font-bold text-slate-800 dark:text-white">{{ number_format($recipe->average_rating, 1) }}</div>
                                <div class="flex justify-center my-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $i <= round($recipe->average_rating) ? 'text-amber-500' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-sm text-slate-500 dark:text-slate-300">{{ $recipe->reviews_count }} ulasan</p>
                            </div>

                            <div class="space-y-2">
                                @for ($rating = 5; $rating >= 1; $rating--)
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm text-slate-600 dark:text-slate-300 w-3">{{ $rating }}</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <div class="flex-1 bg-slate-200 dark:bg-slate-700 rounded-full h-2">
                                            <div class="bg-amber-500 h-2 rounded-full" style="width: {{ $recipe->reviews_count > 0 ? ($recipe->reviews()->where('rating', $rating)->count() / $recipe->reviews_count) * 100 : 0 }}%"></div>
                                        </div>
                                        <span class="text-sm text-slate-600 dark:text-slate-300 w-8 text-right">{{ $recipe->reviews_count > 0 ? $recipe->reviews()->where('rating', $rating)->count() : 0 }}</span>
                                    </div>
                                @endfor
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center text-center text-sm text-slate-500 dark:text-slate-300 gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 11V7a1 1 0 112 0v4h4a1 1 0 110 2h-4v4a1 1 0 11-2 0v-4H7a1 1 0 110-2h4z" />
                                </svg>
                                <p>Belum ada rating yang ditampilkan. Jadilah yang pertama memberikan ulasan!</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="lg:col-span-2">
                    <!-- Review Form -->
                    @auth
                    <div id="review-form" class="bg-white dark:bg-slate-900 rounded-2xl border border-rose-100/60 dark:border-slate-800 shadow-sm p-6 mb-6">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-4">Tulis Ulasan Anda</h3>
                        <form action="{{ route('recipes.reviews.store', $recipe) }}" method="POST">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Rating</label>
                                    <div class="flex gap-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button" onclick="setRating({{ $i }})" class="rating-btn text-2xl text-slate-300 hover:text-amber-500 focus:outline-none" data-rating="{{ $i }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            </button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="rating-value" value="5" required>
                                </div>
                                <div>
                                    <label for="comment" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Ulasan</label>
                                    <textarea id="comment" name="comment" rows="4" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent" placeholder="Bagikan pengalaman Anda dengan resep ini..." required></textarea>
                                </div>
                                <div id="review-preview" class="hidden rounded-2xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900/80 p-4 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Preview Ulasan</p>
                                        <div class="flex items-center gap-1" id="review-preview-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="h-4 w-4 review-preview-star text-slate-300" data-star="{{ $i }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>
                                    <p id="review-preview-text" class="text-sm text-slate-600 dark:text-slate-300"></p>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit" class="px-6 py-2 rounded-full bg-rose-500 text-white font-medium hover:bg-rose-600 transition-colors">
                                        Kirim Ulasan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    @endauth
                    
                    <!-- Reviews List -->
                    <div class="space-y-4">
                        @forelse ($reviews as $review)
                            <article class="bg-white dark:bg-slate-900 border border-rose-100/60 dark:border-slate-800 rounded-2xl p-6 shadow-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-400 to-amber-400 flex items-center justify-center text-white font-semibold">
                                            {{ Str::upper(Str::substr($review->author->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $review->author->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $review->created_at?->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="flex items-center gap-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $i <= $review->rating ? 'text-amber-500' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full {{ $review->moderation_status === 'approved' ? 'bg-emerald-100 text-emerald-600' : ($review->moderation_status === 'pending' ? 'bg-amber-100 text-amber-600' : 'bg-rose-100 text-rose-600') }}">
                                            {{ ucfirst($review->moderation_status ?? 'pending') }}
                                        </span>
                                    </div>
                                </div>
                                <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">{{ $review->comment }}</p>
                                
                                <!-- Review Actions -->
                                @auth
                                    @if (auth()->user()->id === $review->user_id)
                                        <div class="mt-3 flex justify-end">
                                            <form action="{{ route('recipes.reviews.destroy', [$recipe, $review]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-rose-500 hover:text-rose-600">Hapus</button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </article>
                        @empty
                            <div class="text-center py-8">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <h3 class="mt-2 text-lg font-medium text-slate-900 dark:text-white">Belum ada ulasan</h3>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Jadilah yang pertama memberikan ulasan untuk resep ini!</p>
                            </div>
                        @endforelse
                    </div>
                    
                    <!-- Reviews Pagination -->
                    @if ($reviews->hasPages())
                        <div class="mt-6">
                            {{ $reviews->links() }}
                        </div>
                    @endif

                    @guest
                        <p class="mt-6 text-xs text-slate-500 dark:text-slate-400 text-center">Silakan <a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" class="text-rose-500 hover:text-rose-600 font-medium">masuk</a> atau <a href="{{ route('register') }}" class="text-rose-500 hover:text-rose-600 font-medium">daftar</a> untuk memberikan ulasan.</p>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <!-- Related Recipes Section -->
    <section class="py-16 bg-rose-50/80 dark:bg-slate-900/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Resep Terkait</h2>
                <a href="{{ route('recipes.index') }}" class="text-sm font-medium text-rose-500 hover:text-rose-600">Lihat semua</a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($relatedRecipes as $related)
                    <a href="{{ route('recipes.show', $related->slug) }}" class="group block bg-white dark:bg-slate-900 rounded-2xl border border-rose-100/60 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="aspect-[4/3] bg-gradient-to-br from-rose-100 to-amber-100">
                            @if ($related->cover_image_path)
                                <img src="{{ Storage::url($related->cover_image_path) }}" alt="{{ $related->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-white line-clamp-2">{{ $related->title }}</h3>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-xs text-slate-500 dark:text-slate-300">{{ $related->total_time_minutes ?? '—' }} menit</p>
                                <div class="flex items-center gap-1 text-xs text-amber-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span>{{ number_format($related->average_rating, 1) }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-slate-500 dark:text-slate-300">Belum ada resep terkait.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Rating functionality
    function setRating(rating) {
        const ratingInput = document.getElementById('rating-value');
        if (!ratingInput) {
            return;
        }

        ratingInput.value = rating;
        
        // Update star display
        const stars = document.querySelectorAll('.rating-btn');
        if (!stars.length) {
            return;
        }

        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.remove('text-slate-300');
                star.classList.add('text-amber-500');
            } else {
                star.classList.remove('text-amber-500');
                star.classList.add('text-slate-300');
            }

            const icon = star.querySelector('svg');
            if (icon) {
                icon.classList.toggle('text-amber-500', index < rating);
                icon.classList.toggle('text-slate-300', index >= rating);
            }

            star.setAttribute('aria-pressed', index < rating ? 'true' : 'false');
        });

        updateReviewPreview({ rating });
    }

    // Initialize rating display
    document.addEventListener('DOMContentLoaded', function() {
        const initialRating = parseInt(document.getElementById('rating-value')?.value ?? '5', 10) || 5;
        setRating(initialRating);

        const commentField = document.getElementById('comment');
        if (commentField) {
            commentField.addEventListener('input', () => updateReviewPreview({ comment: commentField.value }));
        }
    });

    function updateReviewPreview({ rating, comment }) {
        const previewContainer = document.getElementById('review-preview');
        const previewText = document.getElementById('review-preview-text');
        const previewStars = document.querySelectorAll('.review-preview-star');

        if (!previewContainer || !previewText || !previewStars.length) {
            return;
        }

        if (typeof rating === 'number') {
            previewStars.forEach((star) => {
                const starValue = parseInt(star.dataset.star ?? '0', 10);
                const isActive = starValue <= rating && rating > 0;
                star.classList.toggle('text-amber-400', isActive);
                star.classList.toggle('text-slate-300', !isActive);
            });
        }

        if (typeof comment === 'string') {
            previewText.textContent = comment.trim();
        }

        const hasContent = (previewText.textContent ?? '').length > 0 || ratingInputHasValue();
        previewContainer.classList.toggle('hidden', !hasContent);
    }

    function ratingInputHasValue() {
        const ratingInput = document.getElementById('rating-value');
        return Boolean(parseInt(ratingInput?.value ?? '0', 10));
    }
    
    // Timer functionality
    function startTimer(step) {
        const minutes = prompt(`Set timer for step ${step} (in minutes):`);
        if (minutes && !isNaN(minutes) && minutes > 0) {
            const totalSeconds = minutes * 60;
            let remainingSeconds = totalSeconds;
            
            const timerWindow = window.open('', '_blank', 'width=400,height=200');
            timerWindow.document.write(`
                <html>
                <head>
                    <title>Recipe Timer</title>
                    <style>
                        body { font-family: system-ui, sans-serif; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; margin: 0; background-color: #fef2f2; }
                        .timer { font-size: 3rem; font-weight: bold; color: #f43f5e; margin-bottom: 1rem; }
                        .step { font-size: 1.2rem; color: #64748b; margin-bottom: 2rem; }
                        .progress { width: 80%; height: 10px; background-color: #e2e8f0; border-radius: 5px; overflow: hidden; }
                        .progress-bar { height: 100%; background-color: #f43f5e; transition: width 1s linear; }
                    </style>
                </head>
                <body>
                    <div class="step">Step ${step}</div>
                    <div class="timer">${formatTime(remainingSeconds)}</div>
                    <div class="progress">
                        <div class="progress-bar" id="progress-bar"></div>
                    </div>
                    <script>
                        function formatTime(seconds) {
                            const mins = Math.floor(seconds / 60);
                            const secs = seconds % 60;
                            return \`\${mins.toString().padStart(2, '0')}:\${secs.toString().padStart(2, '0')}\`;
                        }
                        
                        let remainingSeconds = ${totalSeconds};
                        const totalSeconds = ${totalSeconds};
                        const timerElement = document.querySelector('.timer');
                        const progressBar = document.getElementById('progress-bar');
                        
                        const interval = setInterval(() => {
                            remainingSeconds--;
                            timerElement.textContent = formatTime(remainingSeconds);
                            progressBar.style.width = \`\${((totalSeconds - remainingSeconds) / totalSeconds) * 100}%\`;
                            
                            if (remainingSeconds <= 0) {
                                clearInterval(interval);
                                document.body.style.backgroundColor = '#f43f5e';
                                document.body.style.color = 'white';
                                timerElement.textContent = 'Time\\'s up!';
                                
                                // Play notification sound (if supported)
                                const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
                                audio.play();
                            }
                        }, 1000);
                    <\/script>
                </body>
                </html>
            `);
        }
    }
    
    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }
    
    // Adjust ingredient quantities based on serving size
    function adjustQuantity(text, multiplier) {
        // This is a simplified version - in a real app, you'd want more sophisticated parsing
        return text.replace(/(\d+(?:\.\d+)?)(?:\s*([a-zA-Z]+))?/g, (match, amount, unit) => {
            const newAmount = (parseFloat(amount) * multiplier).toFixed(1);
            return `${newAmount} ${unit || ''}`;
        });
    }
</script>
@endpush