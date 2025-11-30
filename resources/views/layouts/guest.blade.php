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
                background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%);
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
            
            /* Form styles */
            .form-input {
                background-color: rgba(255, 255, 255, 0.8);
                border: 2px solid var(--border-color);
                color: var(--text-primary);
                border-radius: 12px;
                padding: 12px 16px;
                width: 100%;
                transition: all 0.3s ease;
            }
            
            .form-input:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
                outline: none;
            }
            
            .btn-primary {
                background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
                color: white;
                border: none;
                padding: 12px 24px;
                border-radius: 9999px;
                font-weight: 600;
                transition: all 0.3s ease;
                box-shadow: 0 4px 6px rgba(236, 72, 153, 0.2);
                width: 100%;
            }
            
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 7px 14px rgba(236, 72, 153, 0.3);
            }
            
            .btn-secondary {
                background: transparent;
                color: var(--primary-color);
                border: 2px solid var(--primary-color);
                padding: 12px 24px;
                border-radius: 9999px;
                font-weight: 600;
                transition: all 0.3s ease;
                width: 100%;
            }
            
            .btn-secondary:hover {
                background-color: var(--primary-color);
                color: white;
            }
            
            /* Animation */
            @keyframes float {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
                100% { transform: translateY(0px); }
            }
            
            @keyframes pulse-slow {
                0% { opacity: 0.6; }
                50% { opacity: 1; }
                100% { opacity: 0.6; }
            }
            
            .float-animation {
                animation: float 6s ease-in-out infinite;
            }
            
            .pulse-animation {
                animation: pulse-slow 4s ease-in-out infinite;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <!-- Decorative Background Elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-pink-200/20 rounded-full filter blur-3xl pulse-animation"></div>
            <div class="absolute top-40 -left-40 w-80 h-80 bg-purple-200/20 rounded-full filter blur-3xl pulse-animation" style="animation-delay: 1s;"></div>
            <div class="absolute -bottom-40 right-20 w-80 h-80 bg-rose-200/20 rounded-full filter blur-3xl pulse-animation" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-20 left-20 w-80 h-80 bg-amber-200/20 rounded-full filter blur-3xl pulse-animation" style="animation-delay: 3s;"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">
            {{-- Theme toggle removed: dark mode enforced --}}

            <!-- Logo -->
            <div class="mb-8 float-animation">
                <a href="/" class="flex items-center justify-center">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 flex items-center justify-center shadow-xl">
                        <span class="text-4xl">🍰</span>
                    </div>
                </a>
            </div>

            <!-- Form Container -->
            <div class="w-full sm:max-w-md px-6 py-8 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md shadow-2xl overflow-hidden rounded-3xl border border-pink-100/60 dark:border-pink-800/60">
                <!-- Form Header -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-500 mb-2">
                        Dapur Manis
                    </h1>
                    <p class="text-slate-600 dark:text-slate-300">
                        {{ $headerText ?? 'Selamat datang di komunitas dessert kami' }}
                    </p>
                </div>

                <!-- Form Content -->
                <div class="space-y-6">
                    {{ $slot }}
                </div>

                <!-- Form Footer -->
                <div class="mt-8 pt-6 border-t border-pink-100/60 dark:border-pink-800/60 text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        {{ $footerText ?? 'Bergabunglah dengan ribuan pecinta dessert di seluruh Indonesia' }}
                    </p>
                </div>
            </div>

            <!-- Additional Links -->
            <div class="mt-8 text-center">
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    {{ $additionalText ?? 'Butuh bantuan?' }}
                    <a href="#" class="text-pink-500 hover:text-pink-600 dark:text-pink-400 dark:hover:text-pink-300 font-medium transition-colors">
                        Hubungi kami
                    </a>
                </p>
            </div>
        </div>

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