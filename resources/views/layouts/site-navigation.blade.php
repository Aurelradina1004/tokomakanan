@php
    $unreadNotificationsCount = $unreadNotificationsCount ?? 0;
    $notifications = $notifications ?? [];
    $notificationPayload = $notificationPayload ?? [];
    $notificationsEndpoint = $notificationsEndpoint ?? null;
@endphp

<nav
    x-data="siteNavigation()"
    x-init="init({
        notifications: @js($notificationPayload),
        unreadCount: {{ $unreadNotificationsCount }},
        endpoint: @js($notificationsEndpoint)
    })"
    class="bg-white/80 dark:bg-midnight/80 backdrop-blur-xl border-b border-rose-100/60 dark:border-plum-800/60 shadow-soft sticky top-0 z-40"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo and Brand -->
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-full bg-gradient-rose flex items-center justify-center text-white text-2xl shadow-glow transition-transform duration-300 group-hover:-translate-y-[2px]">
                        🍰
                    </div>
                    <div class="leading-tight">
                        <span class="block text-lg font-heading text-gradient-rose">Dapur</span>
                        <span class="block text-lg font-heading text-plum-700 dark:text-ivory">Manis</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center gap-4">
                    <a href="{{ route('home') }}" class="chip transition-all {{ request()->routeIs('home') ? 'bg-gradient-rose text-white shadow-glow ring-0' : '' }}">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Beranda
                        </span>
                    </a>
                    <a href="{{ route('recipes.index') }}" class="chip transition-all {{ request()->routeIs('recipes.*') ? 'bg-gradient-rose text-white shadow-glow ring-0' : '' }}">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Resep
                        </span>
                    </a>
                    <!-- <a href="{{ route('gallery.index') }}" class="chip transition-all {{ request()->routeIs('gallery.*') ? 'bg-gradient-rose text-white shadow-glow ring-0' : '' }}">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Galer
                        </span>
                    </a> -->
                    <a href="{{ route('member.recipes.index') }}" class="chip transition-all {{ request()->routeIs('member.*') ? 'bg-gradient-rose text-white shadow-glow ring-0' : '' }}">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Dashboard
                        </span>
                    </a>
                </div>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center gap-4">
                <!-- Search Bar -->
                <div class="hidden md:block relative" x-data="{ searchOpen: false }">
                    <button @click="searchOpen = !searchOpen" class="p-2 rounded-full text-plum-500 hover:text-rose-500 hover:bg-blossom/40 dark:hover:bg-plum-800/40 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                    
                    <div x-show="searchOpen" @click.away="searchOpen = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95" class="absolute right-0 mt-2 w-64 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-pink-100/60 dark:border-pink-800/60 overflow-hidden">
                        <form action="{{ route('recipes.index') }}" method="GET" class="p-3">
                            <div class="relative">
                                <input type="text" name="search" placeholder="Cari resep..." class="w-full pl-10 pr-4 py-2 bg-slate-100 dark:bg-slate-700 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="relative">
                    <button
                        @click="toggleNotifications"
                        class="relative p-2 rounded-full text-plum-500 hover:text-rose-500 hover:bg-blossom/40 dark:hover:bg-plum-800/40 transition-all duration-200"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <template x-if="store.notifications.unreadCount > 0">
                            <span class="absolute top-0 right-0 w-5 h-5 bg-gradient-to-r from-pink-500 to-purple-500 text-white text-xs rounded-full flex items-center justify-center">
                                <span x-text="store.notifications.unreadCount"></span>
                            </span>
                        </template>
                    </button>
                    
                    <div
                        x-show="store.notifications.open"
                        @click.away="store.notifications.open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="absolute right-0 mt-2 w-80 bg-white/95 dark:bg-midnight/90 rounded-3xl shadow-card border border-rose-100/60 dark:border-plum-700/40 overflow-hidden backdrop-blur-xl"
                    >
                        <div class="p-4 border-b border-rose-100/60 dark:border-plum-700/40">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-plum-700 dark:text-ivory">Notifikasi</h3>
                                <span class="badge-soft">Feed</span>
                            </div>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <template x-if="store.notifications.loading">
                                <div class="p-8 text-center">
                                    <div class="loader mx-auto mb-3"></div>
                                    <p class="text-sm text-slate-500 dark:text-slate-300">Memuat notifikasi...</p>
                                </div>
                            </template>
                            <template x-if="!store.notifications.loading && store.notifications.items.length === 0">
                                <div class="p-8 text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-rose-200 dark:text-rose-500 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    <p class="text-sm text-slate-500 dark:text-slate-300">Tidak ada notifikasi baru</p>
                                </div>
                            </template>
                            <template x-if="!store.notifications.loading && store.notifications.items.length > 0">
                                <div>
                                    <template x-for="notification in store.notifications.items" :key="notification.id">
                                        <a :href="notification.url || '#'" class="block p-4 hover:bg-rose-50/70 dark:hover:bg-plum-800/40 transition-colors border-b border-rose-100/40 dark:border-plum-700/40">
                                            <div class="flex items-start gap-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-rose flex items-center justify-center text-white flex-shrink-0 shadow-soft">
                                                    <span class="text-xs font-bold" x-text="notification.initials"></span>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-semibold text-plum-700 dark:text-ivory truncate" x-text="notification.title"></p>
                                                    <p class="text-xs text-slate-500 dark:text-slate-300 mt-1" x-text="notification.timestamp"></p>
                                                    <template x-if="notification.message">
                                                        <p class="text-xs text-slate-500 dark:text-slate-300 mt-1 line-clamp-2" x-text="notification.message"></p>
                                                    </template>
                                                </div>
                                                <template x-if="!notification.read">
                                                    <div class="w-2 h-2 rounded-full bg-rose-400 mt-2"></div>
                                                </template>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </template>
                        </div>
                        <div class="p-3 border-t border-rose-100/60 dark:border-plum-700/40 bg-rose-50/60 dark:bg-plum-800/30 text-center">
                            <a href="{{ route('notifications.index') }}" class="text-sm font-semibold text-gradient-rose hover:opacity-80">Lihat semua notifikasi</a>
                        </div>
                    </div>
                </div>

                <!-- Authenticated User Actions -->
                @auth
                    <a href="{{ route('member.recipes.create') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 dark:border-pink-700 dark:text-pink-400 dark:hover:bg-pink-900/20 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="text-sm font-medium">Resep Baru</span>
                    </a>
                    
                    <div class="hidden sm:flex items-center gap-3">
                        <div class="text-sm text-slate-500 dark:text-slate-300">
                            <span class="font-medium text-slate-700 dark:text-slate-200">Hai, {{ Auth::user()->name }}</span>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 dark:border-pink-700 dark:text-pink-400 dark:hover:bg-pink-900/20 transition-all duration-200">
                        <span class="text-sm font-medium">Masuk</span>
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white text-sm font-medium shadow-md shadow-pink-200/50 hover:shadow-lg hover:from-pink-600 hover:to-purple-600 transition-all duration-200 transform hover:-translate-y-0.5">
                        <span>Gabung</span>
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <div class="flex items-center lg:hidden">
                    <button @click="open = !open" class="p-2 rounded-md text-slate-500 hover:text-pink-500 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200">
                        <svg class="h-6 w-6" :class="{'hidden': open, 'inline-flex': ! open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="h-6 w-6" :class="{'hidden': ! open, 'inline-flex': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="lg:hidden border-t border-pink-100/60 dark:border-pink-900/60 bg-white dark:bg-slate-950">
        <div class="px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2 rounded-full text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200 {{ request()->routeIs('home') ? 'text-pink-500 dark:text-pink-400 bg-pink-50 dark:bg-pink-900/20' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Beranda
            </a>
            <a href="{{ route('recipes.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-full text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200 {{ request()->routeIs('recipes.*') ? 'text-pink-500 dark:text-pink-400 bg-pink-50 dark:bg-pink-900/20' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Resep
            </a>
            <a href="{{ route('gallery.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-full text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200 {{ request()->routeIs('gallery.*') ? 'text-pink-500 dark:text-pink-400 bg-pink-50 dark:bg-pink-900/20' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Galeri
            </a>
            <a href="{{ route('member.recipes.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-full text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-pink-500 dark:hover:text-pink-400 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200 {{ request()->routeIs('member.*') ? 'text-pink-500 dark:text-pink-400 bg-pink-50 dark:bg-pink-900/20' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Dashboard
            </a>
        </div>

        <div class="border-t border-pink-100/60 dark:border-pink-900/60 px-4 py-3 space-y-2">
            @auth
                <div class="flex items-center gap-3 px-4 py-2">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-800 dark:text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                
                <div class="flex gap-3 px-4 py-2">
                    <a href="{{ route('member.recipes.create') }}" class="flex items-center gap-2 px-3 py-1 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 dark:border-pink-700 dark:text-pink-400 dark:hover:bg-pink-900/20 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="text-sm">Resep Baru</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3 py-1 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 dark:border-pink-700 dark:text-pink-400 dark:hover:bg-pink-900/20 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="text-sm">Profil</span>
                    </a>
                </div>
                
                <form method="POST" action="{{ route('logout') }}" class="px-4 py-2">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-3 py-1 rounded-full border border-pink-200 text-slate-500 hover:text-pink-500 hover:bg-pink-50 dark:border-pink-700 dark:text-slate-400 dark:hover:text-pink-400 dark:hover:bg-pink-900/20 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="text-sm">Keluar</span>
                    </button>
                </form>
            @else
                <div class="flex gap-3 px-4 py-2">
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-3 py-1 rounded-full border border-pink-200 text-pink-500 hover:bg-pink-50 dark:border-pink-700 dark:text-pink-400 dark:hover:bg-pink-900/20 transition-all duration-200">
                        <span class="text-sm">Masuk</span>
                    </a>
                    <a href="{{ route('register') }}" class="flex items-center gap-2 px-3 py-1 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white text-sm font-medium shadow-md shadow-pink-200/50 hover:shadow-lg hover:from-pink-600 hover:to-purple-600 transition-all duration-200 transform hover:-translate-y-0.5">
                        <span>Gabung</span>
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>

@push('scripts')
    <script>
        window.siteNavigation = window.siteNavigation || function () {
            return {
                store: {
                    notifications: {
                        open: false,
                        loading: false,
                        loaded: false,
                        items: [],
                        unreadCount: 0,
                        endpoint: null,
                        error: null,
                    },
                },
                init(payload = {}) {
                    const notifications = payload.notifications ?? [];
                    const unreadCount = payload.unreadCount ?? 0;
                    const endpoint = payload.endpoint ?? null;

                    this.store.notifications.items = notifications;
                    this.store.notifications.unreadCount = unreadCount;
                    this.store.notifications.endpoint = endpoint;
                    this.store.notifications.loaded = notifications.length > 0;
                },
                toggleNotifications() {
                    this.store.notifications.open = !this.store.notifications.open;

                    if (this.store.notifications.open) {
                        this.fetchNotifications();
                    }
                },
                async fetchNotifications() {
                    const state = this.store.notifications;

                    if (!state.endpoint || state.loading || state.loaded) {
                        return;
                    }

                    state.loading = true;
                    state.error = null;

                    try {
                        const response = await fetch(state.endpoint, {
                            headers: {
                                'Accept': 'application/json',
                            },
                            credentials: 'same-origin',
                        });

                        if (!response.ok) {
                            throw new Error('Failed to load notifications');
                        }

                        const data = await response.json();

                        state.items = Array.isArray(data.data) ? data.data : [];
                        state.unreadCount = Number(data.unread_count ?? state.unreadCount);
                        state.loaded = true;
                    } catch (error) {
                        state.error = error.message ?? 'Terjadi kesalahan saat memuat notifikasi';
                    } finally {
                        state.loading = false;
                    }
                },
            };
        };
    </script>
@endpush