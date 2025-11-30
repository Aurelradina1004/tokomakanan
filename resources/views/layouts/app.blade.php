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
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        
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
        
        <!-- Custom Styles -->
        <style>
            :root {
                --primary-color: #ec4899;
                --secondary-color: #a855f7;
                --accent-color: #f97316;
                --primary-light: #fce7f3;
                --secondary-light: #f3e8ff;
                --accent-light: #ffedd5;
                --text-primary: #1e293b;
                --text-secondary: #475569;
                --bg-primary: #ffffff;
                --bg-secondary: #fdf2f8;
                --border-color: #fbcfe8;
            }
            
            [data-theme="dark"] {
                --primary-color: #db2777;
                --secondary-color: #9333ea;
                --accent-color: #ea580c;
                --primary-light: #831843;
                --secondary-light: #6b21a8;
                --accent-light: #7c2d12;
                --text-primary: #f8fafc;
                --text-secondary: #e2e8f0;
                --bg-primary: #1e1b4b;
                --bg-secondary: #2e1065;
                --border-color: #581c87;
            }
            
            body {
                font-family: 'Figtree', sans-serif;
                background-color: var(--bg-secondary);
                color: var(--text-primary);
                transition: background-color 0.3s ease, color 0.3s ease;
            }
            
            /* Custom scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }
            
            ::-webkit-scrollbar-track {
                background: rgba(255, 255, 255, 0.1);
                border-radius: 10px;
            }
            
            ::-webkit-scrollbar-thumb {
                background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
                border-radius: 10px;
            }
            
            ::-webkit-scrollbar-thumb:hover {
                background: linear-gradient(to bottom, #db2777, #9333ea);
            }
            
            /* Selection color */
            ::selection {
                background-color: var(--primary-light);
                color: var(--primary-color);
            }
            
            /* Focus styles */
            button:focus, a:focus, input:focus, textarea:focus, select:focus {
                outline: 2px solid var(--primary-color);
                outline-offset: 2px;
            }
            
            /* Loading animation */
            .loader {
                border: 3px solid rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                border-top: 3px solid var(--primary-color);
                width: 20px;
                height: 20px;
                animation: spin 1s linear infinite;
            }
            
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            /* Button styles */
            .btn-primary {
                background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
                color: white;
                border: none;
                padding: 0.625rem 1.25rem;
                border-radius: 9999px;
                font-weight: 600;
                transition: all 0.3s ease;
                box-shadow: 0 4px 6px rgba(236, 72, 153, 0.2);
            }
            
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 7px 14px rgba(236, 72, 153, 0.3);
            }
            
            .btn-secondary {
                background: transparent;
                color: var(--primary-color);
                border: 2px solid var(--primary-color);
                padding: 0.625rem 1.25rem;
                border-radius: 9999px;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            
            .btn-secondary:hover {
                background-color: var(--primary-color);
                color: white;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen dark">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-gradient-to-r from-pink-50 to-purple-50 dark:from-pink-950 dark:to-purple-950 shadow-sm">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @elseif (View::hasSection('header'))
                <header class="bg-gradient-to-r from-pink-50 to-purple-50 dark:from-pink-950 dark:to-purple-950 shadow-sm">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        @yield('header')
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="pb-12">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>
            
            <!-- Footer -->
            <footer class="bg-gradient-to-r from-pink-100 to-purple-100 dark:from-pink-950 dark:to-purple-950 border-t border-pink-200 dark:border-pink-800">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <div class="flex items-center gap-2 mb-4 md:mb-0">
                            <span class="text-2xl">🍰</span>
                            <span class="text-xl font-bold text-pink-600 dark:text-pink-400">Dapur Manis</span>
                        </div>
                        <div class="flex items-center gap-6">
                            <a href="#" class="text-pink-600 dark:text-pink-400 hover:text-pink-700 dark:hover:text-pink-300 transition-colors">Tentang</a>
                            <a href="#" class="text-pink-600 dark:text-pink-400 hover:text-pink-700 dark:hover:text-pink-300 transition-colors">Kebijakan Privasi</a>
                            <a href="#" class="text-pink-600 dark:text-pink-400 hover:text-pink-700 dark:hover:text-pink-300 transition-colors">Syarat & Ketentuan</a>
                            <div class="flex items-center gap-3">
                                <a href="#" class="w-8 h-8 rounded-full bg-pink-500 text-white flex items-center justify-center hover:bg-pink-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                                <a href="#" class="w-8 h-8 rounded-full bg-pink-500 text-white flex items-center justify-center hover:bg-pink-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                    </svg>
                                </a>
                                <a href="#" class="w-8 h-8 rounded-full bg-pink-500 text-white flex items-center justify-center hover:bg-pink-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1112.324 0 6.162 6.162 0 01-12.324 0zM12 16a4 4 0 110-8 4 4 0 010 8zm4.965-10.405a1.44 1.44 0 112.881.001 1.44 1.44 0 01-2.881-.001z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-6 border-t border-pink-200 dark:border-pink-800 text-center text-sm text-pink-600 dark:text-pink-400">
                        &copy; {{ date('Y') }} Dapur Manis. All rights reserved.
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