<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    class="scroll-smooth dark"
    data-theme="dark"
>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Dapur Manis') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Nunito+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
        
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍰</text></svg>">

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.documentElement.classList.add('dark');
                document.documentElement.dataset.theme = 'dark';
                localStorage.setItem('theme', 'dark');
            });
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Custom Scrollbar -->
        <style>
            ::-webkit-scrollbar {
                width: 10px;

                height: 10px;
            }

            ::-webkit-scrollbar-track {
                background: rgba(248, 187, 208, 0.25);
            }

            ::-webkit-scrollbar-thumb {
                background: linear-gradient(135deg, rgba(240, 98, 146, 0.85), rgba(156, 39, 176, 0.85));
                border-radius: 999px;
            }
        </style>
    </head>
    <body class="font-sans antialiased dark">
        <!-- Decorative Background Elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-[-120px] left-[-80px] w-[420px] h-[420px] bg-blossom/40 rounded-full blur-[160px] animate-float"></div>
            <div class="absolute top-40 right-[-100px] w-[360px] h-[360px] bg-rose-200/40 rounded-full blur-[140px] animate-float" style="animation-delay: 1.5s;"></div>
            <div class="absolute bottom-[-180px] left-1/2 -translate-x-1/2 w-[520px] h-[520px] bg-mulberry/25 rounded-full blur-[180px] animate-float" style="animation-delay: 3s;"></div>
        </div>

        <div class="min-h-screen flex flex-col">
            <!-- Enhanced Navigation -->
            @include('layouts.site-navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-gradient-to-r from-pink-50 to-purple-50 dark:from-pink-950 dark:to-purple-950 shadow-sm">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>
            
            <!-- Enhanced Footer -->
            <footer class="relative border-t border-rose-100/60 dark:border-plum-800/60 bg-white/80 dark:bg-midnight/80 backdrop-blur-2xl">
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute top-[-80px] left-[10%] w-[240px] h-[240px] bg-blossom/30 rounded-full blur-[140px]"></div>
                    <div class="absolute bottom-[-120px] right-[15%] w-[280px] h-[280px] bg-mulberry/20 rounded-full blur-[160px]"></div>
                </div>
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                        <div class="space-y-5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                    🍰
                                </div>
                                <span class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-500">Dapur Manis</span>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-300">
                                Komunitas dessert terbesar di Indonesia. Berbagi resep, inspirasi, dan cinta untuk manisnya hidup.
                            </p>
                            <div class="flex space-x-4">
                                <a href="#" class="w-10 h-10 rounded-full bg-pink-500 text-white flex items-center justify-center hover:bg-pink-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-pink-500 text-white flex items-center justify-center hover:bg-pink-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-pink-500 text-white flex items-center justify-center hover:bg-pink-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.259-.014 3.668-.072 4.948-.2 4.358-2.618 6.78-2.618 6.98-6.98.059-1.281.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.98-6.98-1.281-.059-1.69-.073-4.948-.073-3.259 0-3.667.014-4.947.072-4.354.2-6.782 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.196 4.354 2.617 6.78 6.98 6.98 1.281.059 1.689.073 4.948.073zm0-2.163c-3.259 0-3.667.014-4.947.072-4.354.2-6.782 2.618-6.98 6.98-1.281.059-1.689.073-4.948.073-3.259 0-3.667-.014-4.947-.072-4.354-.2-6.782-2.618-6.98-6.98-1.281-.059-1.69-.073-4.948-.073-3.259 0-3.667.014-4.947.072-4.354.2-6.782 2.618-6.98 6.98-1.281.059-1.69-.073-4.948-.073z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Quick Links -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Menu Cepat</h3>
                            <ul class="space-y-2">
                                <li><a href="{{ route('home') }}" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Beranda</a></li>
                                <li><a href="{{ route('recipes.index') }}" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Resep</a></li>
                                <li><a href="{{ route('gallery.index') }}" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Galeri</a></li>
                                <li><a href="{{ route('about') }}" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Tentang Kami</a></li>
                            </ul>
                        </div>
                        
                        <!-- Categories -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Kategori Populer</h3>
                            <ul class="space-y-2">
                                <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Kue</a></li>
                                <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Puding</a></li>
                                <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Es Krim</a></li>
                                <li><a href="#" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Pai</a></li>
                            </ul>
                        </div>
                        
                        <!-- Contact -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Hubungi Kami</h3>
                            <ul class="space-y-2">
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <a href="mailto:halo@dapurmanis.id" class="text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">halo@dapurmanis.id</a>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3.64 21 3 19a2 2 0 01-2-2v-1z" />
                                    </svg>
                                    <span class="text-slate-600 dark:text-slate-300">+62 812 3456</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-8 border-t border-rose-100/60 dark:border-plum-800/60 flex flex-col md:flex-row justify-between items-center">
                        <div class="text-sm text-slate-600 dark:text-slate-300">
                            &copy; {{ date('Y') }} Dapur Manis. All rights reserved.
                        </div>
                        <div class="flex items-center space-x-4 mt-4 md:mt-0">
                            <a href="#" class="text-sm text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Kebijakan Privasi</a>
                            <a href="#" class="text-sm text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 transition-colors">Syarat & Ketentuan</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Enhanced Toast Notifications -->
        @if (session('status') || session('error'))
            @php
                $toastMessage = session('status') ?? session('error');
                $isSuccess = session()->has('status');
                $toastType = $isSuccess ? 'success' : 'error';
                $toastIcon = $isSuccess ? '✅' : '⚠️';
                $toastBg = $isSuccess ? 'bg-gradient-to-r from-green-50 to-emerald-50 border-green-200 text-green-700' : 'bg-gradient-to-r from-red-50 to-pink-50 border-red-200 text-red-700';
                $toastDarkBg = $isSuccess ? 'dark:from-green-900/30 dark:to-emerald-900/30 dark:border-green-700 dark:text-green-300' : 'dark:from-red-900/30 dark:to-pink-900/30 dark:border-red-700 dark:text-red-300';
            @endphp
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 5000)"
                x-show="show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-y-full"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed bottom-6 right-6 z-50 max-w-sm rounded-2xl border shadow-xl p-4 {{ $toastBg }} {{ $toastDarkBg }}">
                <div class="flex items-start gap-3">
                    <span class="text-xl flex-shrink-0">{{ $toastIcon }}</span>
                    <p class="text-sm font-medium flex-1">{{ $toastMessage }}</p>
                    <button type="button" class="ml-auto flex-shrink-0 p-1 rounded-full hover:bg-black/10 dark:hover:bg-white/10 transition-colors" @click="show = false">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Loading Overlay -->
        <div x-data="{ loading: false }" x-show="loading" class="fixed inset-0 bg-white/80 dark:bg-black/50 flex items-center justify-center z-50" style="display: none;">
            <div class="flex flex-col items-center gap-4">
                <div class="loader"></div>
                <p class="text-pink-600 dark:text-pink-400 font-medium">Loading...</p>
            </div>
        </div>

        @stack('scripts')
        
        <!-- Global JavaScript -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Add fade-in animation to elements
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
                
                document.querySelectorAll('.animate-on-scroll').forEach(function(item) {
                    observer.observe(item);
                });
                
                // Initialize Alpine.js store for global state
                Alpine.store('app', {
                    loading: false,
                    setLoading(value) {
                        this.loading = value;
                    }
                });
            });
        </script>
        
        <style>
            @keyframes fade-in {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .animate-fade-in {
                animation: fade-in 0.6s ease-out forwards;
            }
        </style>
    </body>
</html>