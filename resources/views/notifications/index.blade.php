@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-xl text-slate-800 dark:text-white leading-tight">Notifikasi</h2>
            <p class="text-sm text-slate-500 dark:text-slate-300 mt-1">Pantau pembaruan terbaru terkait akun dan aktivitas resep Anda.</p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 px-4 py-1 text-xs text-slate-500 dark:border-slate-700 dark:text-slate-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Terakhir diperbarui {{ now()->diffForHumans() }}
        </div>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card-soft p-6 space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-heading text-plum-700 dark:text-ivory">Kotak Notifikasi</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $notifications->total() }} notifikasi ditemukan.</p>
                    </div>
                    <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full bg-rose-100/70 text-rose-600 dark:bg-rose-500/20 dark:text-rose-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        {{ auth()->user()->unreadNotifications()->count() }} belum dibaca
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse ($presentedNotifications as $notification)
                        <div class="rounded-2xl border border-rose-100/60 dark:border-plum-800/50 bg-white/90 dark:bg-midnight/70 p-4 flex items-start gap-4 transition hover:-translate-y-[1px] hover:shadow-card">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gradient-to-br from-pink-200 to-purple-200 dark:from-plum-600/70 dark:to-plum-800/70 flex items-center justify-center text-base font-semibold text-plum-700 dark:text-ivory">
                                {{ $notification['initials'] }}
                            </div>
                            <div class="flex-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-semibold text-plum-700 dark:text-ivory">{{ $notification['title'] }}</h4>
                                    @unless ($notification['read'])
                                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-200">
                                            Baru
                                        </span>
                                    @endunless
                                </div>
                                @if ($notification['message'])
                                    <p class="text-sm text-slate-600 dark:text-slate-300">{{ $notification['message'] }}</p>
                                @endif
                                <div class="flex items-center gap-3 text-xs text-slate-400 dark:text-slate-500 mt-2">
                                    <span class="inline-flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $notification['timestamp'] ?? 'Baru saja' }}
                                    </span>
                                    @if ($notification['url'])
                                        <a href="{{ $notification['url'] }}" class="inline-flex items-center gap-1 text-rose-500 hover:text-rose-600 dark:text-rose-300 dark:hover:text-rose-200">
                                            Lihat detail
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 space-y-4">
                            <div class="flex justify-center">
                                <span class="text-5xl">🔔</span>
                            </div>
                            <div class="space-y-2">
                                <h3 class="text-lg font-heading text-plum-700 dark:text-ivory">Belum ada notifikasi</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Aktivitas terbaru akun Anda akan muncul di sini.</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="btn-secondary inline-flex">Kembali ke Dashboard</a>
                        </div>
                    @endforelse
                </div>

                <div>
                    {{ $notifications->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
@endsection
