@extends('layouts.site')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
    <!-- Hero Section with Feminine Design -->
    <section class="relative bg-gradient-to-br from-pink-50 via-purple-50 to-rose-50 dark:from-pink-950 dark:via-purple-950 dark:to-rose-950">
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-pink-200/20 rounded-full filter blur-3xl animate-pulse"></div>
        <div class="absolute top-20 right-20 w-64 h-64 bg-purple-200/20 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-rose-200/20 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex items-center gap-2 mb-4">
                <a href="{{ route('gallery.index') }}" class="text-pink-500 hover:text-pink-600 dark:text-pink-400 dark:hover:text-pink-300 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <span class="text-slate-400 dark:text-slate-500">/</span>
                <span class="text-slate-600 dark:text-slate-300">Galeri</span>
                <span class="text-slate-400 dark:text-slate-500">/</span>
                <span class="text-slate-800 dark:text-slate-200 font-medium">{{ $gallery->title }}</span>
            </div>
            
            <div class="grid lg:grid-cols-[3fr,2fr] gap-10 items-start">
                <div class="space-y-6">
                    <!-- Main Image with Enhanced Design -->
                    <div class="relative overflow-hidden rounded-3xl border border-pink-100/60 dark:border-pink-800 shadow-xl">
                        <div class="aspect-[4/3] bg-slate-200">
                            @if ($gallery->image_path)
                                <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105" />
                            @endif
                        </div>
                        
                        <!-- Image Actions -->
                        <div class="absolute top-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="w-10 h-10 rounded-full bg-white/90 dark:bg-slate-800/90 flex items-center justify-center shadow-md hover:bg-white dark:hover:bg-slate-800 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </button>
                            <button class="w-10 h-10 rounded-full bg-white/90 dark:bg-slate-800/90 flex items-center justify-center shadow-md hover:bg-white dark:hover:bg-slate-800 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m9.032 4.026a9.001 9.001 0 01-7.432 0m9.032-4.026A9.001 9.001 0 0112 3c-4.474 0-8.268 2.943-9.543 7a9.001 9.001 0 009.543 7c4.474 0 8.268-2.943 9.543-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Title and Description with Enhanced Design -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 p-6 shadow-lg">
                        <div class="flex items-start justify-between gap-4">
                            <h1 class="text-3xl font-bold text-slate-800 dark:text-white">{{ $gallery->title }}</h1>
                            <button class="p-2 rounded-full bg-pink-100 dark:bg-pink-900/30 text-pink-500 hover:bg-pink-200 dark:hover:bg-pink-900/50 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>
                            </button>
                        </div>
                        <p class="mt-4 text-slate-600 dark:text-slate-300">{{ $gallery->description }}</p>
                        
                        <!-- Tags with Enhanced Design -->
                        @if ($gallery->tags)
                            <div class="mt-6 flex flex-wrap gap-2">
                                @foreach ($gallery->tags as $tag)
                                    <a href="{{ route('gallery.index', ['tag' => $tag]) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-gradient-to-r from-pink-100 to-purple-100 text-pink-600 dark:from-pink-900/30 dark:to-purple-900/30 dark:text-pink-300 text-xs font-semibold hover:from-pink-200 hover:to-purple-200 dark:hover:from-pink-900/50 dark:hover:to-purple-900/50 transition-colors">
                                        #{{ $tag }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                        
                        <!-- Engagement Stats -->
                        <div class="mt-6 flex items-center gap-6 pt-6 border-t border-pink-100/60 dark:border-pink-800">
                            <button class="flex items-center gap-2 text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                <span>{{ $gallery->likes_count ?? 0 }}</span>
                            </button>
                            <button class="flex items-center gap-2 text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <span>{{ $gallery->comments_count ?? 0 }}</span>
                            </button>
                            <button class="flex items-center gap-2 text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m9.032 4.026a9.001 9.001 0 01-7.432 0m9.032-4.026A9.001 9.001 0 0112 3c-4.474 0-8.268 2.943-9.543 7a9.001 9.001 0 009.543 7c4.474 0 8.268-2.943 9.543-7z" />
                                </svg>
                                <span>{{ $gallery->views_count ?? 0 }}</span>
                            </button>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6">
                    <!-- Author Card with Enhanced Design -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 p-6 shadow-lg">
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 flex items-center justify-center text-white font-bold text-xl">
                                    {{ strtoupper(substr($gallery->author->name, 0, 2)) }}
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-green-500 border-2 border-white dark:border-slate-900"></div>
                            </div>
                            <div class="flex-1">
                                <p class="text-lg font-semibold text-slate-800 dark:text-white">{{ $gallery->author->name }}</p>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Anggota Komunitas</p>
                            </div>
                            <button class="p-2 rounded-full bg-pink-100 dark:bg-pink-900/30 text-pink-500 hover:bg-pink-200 dark:hover:bg-pink-900/50 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Author Stats -->
                        <div class="mt-6 grid grid-cols-3 gap-4 text-center">
                            <div>
                                <p class="text-xl font-bold text-slate-800 dark:text-white">{{ $gallery->author->recipes_count ?? 0 }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Resep</p>
                            </div>
                            <div>
                                <p class="text-xl font-bold text-slate-800 dark:text-white">{{ $gallery->author->gallery_items_count ?? 0 }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Foto</p>
                            </div>
                            <div>
                                <p class="text-xl font-bold text-slate-800 dark:text-white">{{ $gallery->author->followers_count ?? 0 }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Pengikut</p>
                            </div>
                        </div>
                        
                        <!-- Follow Button -->
                        <div class="mt-6">
                            @auth
                                @php
                                    $isFollowing = auth()->user()->isFollowing($gallery->author);
                                @endphp
                                <form action="{{ $isFollowing ? route('users.unfollow', $gallery->author) : route('users.follow', $gallery->author) }}" method="POST">
                                    @csrf
                                    @if ($isFollowing)
                                        @method('DELETE')
                                    @endif
                                    <button type="submit" class="w-full px-4 py-2 rounded-full font-semibold transition-all duration-300 transform hover:-translate-y-1 {{ $isFollowing ? 'bg-slate-200 text-slate-700 hover:bg-slate-300 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700' : 'bg-gradient-to-r from-pink-500 to-purple-500 text-white hover:from-pink-600 hover:to-purple-600' }}">
                                        {{ $isFollowing ? 'Berhenti Mengikuti' : 'Ikuti' }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block w-full px-4 py-2 text-center rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-600 transition-all duration-300 transform hover:-translate-y-1">
                                    Masuk untuk Mengikuti
                                </a>
                            @endauth
                        </div>
                    </div>
                    
                    <!-- Related Recipe with Enhanced Design -->
                    @if ($gallery->recipe)
                        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 p-6 shadow-lg">
                            <h2 class="text-lg font-semibold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                Resep Terkait
                            </h2>
                            <a href="{{ route('recipes.show', $gallery->recipe->slug) }}" class="group flex items-center gap-3 p-3 rounded-2xl border border-pink-100/60 dark:border-pink-800 hover:bg-pink-50/60 dark:hover:bg-pink-900/20 transition-all duration-300">
                                <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0">
                                    @if ($gallery->recipe->cover_image_path)
                                        <img src="{{ Storage::url($gallery->recipe->cover_image_path) }}" alt="{{ $gallery->recipe->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white truncate">{{ $gallery->recipe->title }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-300 mt-1">{{ $gallery->recipe->total_time_minutes ?? '—' }} menit • {{ ucfirst($gallery->recipe->difficulty) }}</p>
                                    <div class="flex items-center gap-1 mt-2">
                                        @for($i = 0; $i < 5; $i++)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 {{ $i < floor($gallery->recipe->average_rating) ? 'text-amber-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                        <span class="text-xs text-slate-500 dark:text-slate-300">({{ $gallery->recipe->reviews_count ?? 0 }})</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endif
                    
                    <!-- Share Card with Enhanced Design -->
                    <div class="bg-gradient-to-br from-pink-500 via-rose-500 to-purple-500 rounded-3xl p-6 text-white shadow-lg">
                        <h3 class="text-lg font-semibold mb-4">Bagikan Karya Manis</h3>
                        <p class="text-sm text-pink-50 mb-6">Bantu kreator ini mendapatkan lebih banyak exposure dengan membagikan karyanya.</p>
                        
                        <div class="flex gap-3">
                            <button class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </button>
                            <button class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </button>
                            <button class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.941z"/>
                                </svg>
                            </button>
                            <button class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m9.032 4.026a9.001 9.001 0 01-7.432 0m9.032-4.026A9.001 9.001 0 0112 3c-4.474 0-8.268 2.943-9.543 7a9.001 9.001 0 009.543 7c4.474 0 8.268-2.943 9.543-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Publication Date -->
                    <div class="text-center text-xs text-slate-500 dark:text-slate-400">
                        Dipublikasikan {{ optional($gallery->published_at)->diffForHumans() }}
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Comments Section -->
    <section class="py-16 bg-white/80 dark:bg-slate-950/60">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Komentar</h2>
                <span class="text-sm text-slate-500 dark:text-slate-300">{{ $gallery->comments_count ?? 0 }} komentar</span>
            </div>
            
            <!-- Comment Form -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 p-6 shadow-lg mb-8">
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 flex items-center justify-center text-white font-bold">
                        U
                    </div>
                    <div class="flex-1">
                        <textarea placeholder="Tulis komentar..." class="w-full rounded-2xl border border-pink-100/60 dark:border-pink-800 bg-slate-50 dark:bg-slate-900 text-sm px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent resize-none" rows="3"></textarea>
                        <div class="mt-3 flex justify-end">
                            <button class="px-6 py-2 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-600 transition-all duration-300 transform hover:-translate-y-1">
                                Kirim Komentar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Comments List -->
            <div class="space-y-6">
                @forelse ($gallery->comments ?? [] as $comment)
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 p-6 shadow-lg">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 flex items-center justify-center text-white font-bold flex-shrink-0">
                                {{ strtoupper(substr($comment->author->name, 0, 2)) }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <p class="font-semibold text-slate-800 dark:text-white">{{ $comment->author->name }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                    <button class="p-1 rounded-full hover:bg-pink-100 dark:hover:bg-pink-900/30 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z" />
                                        </svg>
                                    </button>
                                </div>
                                <p class="text-slate-600 dark:text-slate-300">{{ $comment->content }}</p>
                                <div class="mt-3 flex items-center gap-4">
                                    <button class="flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                        </svg>
                                        Suka ({{ $comment->likes_count ?? 0 }})
                                    </button>
                                    <button class="flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        Balas
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="w-20 h-20 rounded-full bg-pink-100 dark:bg-pink-900/30 flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-2">Belum ada komentar</h3>
                        <p class="text-slate-600 dark:text-slate-300">Jadilah yang pertama memberikan komentar pada kreasi ini!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Related Creations Section -->
    <section class="py-16 bg-gradient-to-br from-pink-50/50 to-purple-50/50 dark:from-pink-950/30 dark:to-purple-950/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Kreasi Lainnya</h2>
                <a href="{{ route('gallery.index') }}" class="text-sm font-medium text-pink-500 hover:text-pink-600 flex items-center gap-1">
                    Lihat Semua
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($related as $item)
                    <a href="{{ route('gallery.show', $item->slug) }}" class="group relative overflow-hidden rounded-3xl border border-pink-100/60 dark:border-pink-800 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="aspect-[4/3] bg-slate-200">
                            <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/10 to-transparent p-4 flex flex-col justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <h3 class="text-white font-semibold">{{ $item->title }}</h3>
                            <p class="text-xs text-slate-200 mt-1">oleh {{ $item->author->name }}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <div class="flex items-center gap-1 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="text-xs">{{ $item->likes_count ?? 0 }}</span>
                                </div>
                                <div class="flex items-center gap-1 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span class="text-xs">{{ $item->views_count ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="w-20 h-20 rounded-full bg-pink-100 dark:bg-pink-900/30 flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-2">Belum ada kreasi terkait</h3>
                        <p class="text-slate-600 dark:text-slate-300">Coba jelajahi kategori lain untuk menemukan lebih banyak inspirasi!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Upload CTA Section -->
    <section class="py-16 bg-gradient-to-br from-pink-500 via-rose-500 to-purple-500">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-xl p-8 md:p-12">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-pink-500 to-purple-500 flex items-center justify-center mx-auto mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-slate-800 dark:text-white mb-4">Bagikan Kreasi Dessertmu</h2>
                <p class="text-lg text-slate-600 dark:text-slate-300 mb-8">Bergabunglah dengan komunitas pecinta dessert dan bagikan karya terbaikmu kepada ribuan orang di seluruh Indonesia.</p>
                @php
                    $galleryUploadRoute = null;

                    if (Route::has('member.galleries.create')) {
                        $galleryUploadRoute = route('member.galleries.create');
                    } elseif (Route::has('member.recipes.create')) {
                        $galleryUploadRoute = route('member.recipes.create');
                    } elseif (Route::has('register')) {
                        $galleryUploadRoute = route('register');
                    }
                @endphp

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ $galleryUploadRoute ?? url('/dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold hover:from-pink-600 hover:to-purple-600 transition-all duration-300 transform hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Unggah Foto
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 dark:border-pink-800 dark:text-pink-300 dark:hover:bg-pink-900/20 transition-colors">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to elements on scroll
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
        
        document.querySelectorAll('section > div').forEach(function(item) {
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