@php
    use Illuminate\Support\Str;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-rose-300">Detail Pengguna</p>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $user->name }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Kelola akun, pantau aktivitas, dan ambil tindakan bila diperlukan.</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-500 hover:bg-rose-50 transition">
                ← Kembali ke daftar pengguna
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 dark:border-emerald-800 dark:bg-emerald-900/40 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-2xl border border-rose-200 bg-rose-50 dark:border-rose-800 dark:bg-rose-900/40 px-4 py-3 text-sm text-rose-700 dark:text-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            <section class="grid gap-6 lg:grid-cols-[1.5fr,1fr]">
                <div class="rounded-3xl border border-rose-100/60 bg-white p-6 shadow-sm dark:border-rose-900/40 dark:bg-slate-900">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-rose-400 to-purple-400 text-2xl font-bold text-white shadow-lg">
                                {{ strtoupper(Str::substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-sm uppercase tracking-wide text-slate-400 dark:text-slate-500">{{ $user->role === 'admin' ? 'Administrator' : 'Member' }}</p>
                                <h3 class="text-xl font-semibold text-slate-800 dark:text-white">{{ $user->name }}</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-300">{{ $user->email }}</p>
                                @if ($user->username)
                                    <p class="text-xs text-slate-400 mt-1">Username: {{ '@'.$user->username }}</p>
                                @endif
                                @if ($user->instagram_handle)
                                    <p class="text-xs text-rose-500 mt-1 flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M4 8a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V8zm8 4a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        Instagram: {{ '@'.$user->instagram_handle }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $user->isBanned() ? 'bg-rose-100 text-rose-600 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-300' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </div>

                    <dl class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4 text-sm">
                        <div class="rounded-2xl bg-rose-50/80 p-4 text-center shadow-sm dark:bg-rose-900/20">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-rose-500">Bergabung</dt>
                            <dd class="mt-2 text-lg font-semibold text-slate-800 dark:text-white">{{ optional($user->created_at)->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div class="rounded-2xl bg-purple-50/80 p-4 text-center shadow-sm dark:bg-purple-900/20">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-purple-500">Login Terakhir</dt>
                            <dd class="mt-2 text-lg font-semibold text-slate-800 dark:text-white">{{ optional($user->last_login_at)->diffForHumans() ?? 'Belum pernah' }}</dd>
                        </div>
                        <div class="rounded-2xl bg-emerald-50/80 p-4 text-center shadow-sm dark:bg-emerald-900/20">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-emerald-500">Total Login</dt>
                            <dd class="mt-2 text-lg font-semibold text-slate-800 dark:text-white">{{ number_format($user->login_count ?? 0) }}</dd>
                        </div>
                        <div class="rounded-2xl bg-slate-50/80 p-4 text-center shadow-sm dark:bg-slate-800/40">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Website</dt>
                            <dd class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                @if ($user->website_url)
                                    <a href="{{ $user->website_url }}" target="_blank" class="text-rose-500 hover:text-rose-600">{{ Str::limit($user->website_url, 32) }}</a>
                                @else
                                    <span class="text-slate-400 dark:text-slate-500">Tidak tersedia</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-wrap gap-3 text-xs font-semibold">
                        @if ($user->isBanned())
                            <form action="{{ route('admin.users.unban', $user) }}" method="POST" onsubmit="return confirm('Aktifkan kembali akun ini?');">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-white shadow hover:bg-emerald-600">
                                    Aktifkan kembali
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.users.ban', $user) }}" method="POST" onsubmit="return handleBan(this);">
                                @csrf
                                <input type="hidden" name="reason" value="">
                                <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-rose-500 px-4 py-2 text-white shadow hover:bg-rose-600">
                                    Blokir pengguna
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.users.reset-password', $user) }}" method="POST" onsubmit="return confirm('Kirim link reset password ke {{ $user->email }}?');">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-4 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                Kirim reset password
                            </button>
                        </form>
                    </div>
                </div>

                <div class="rounded-3xl border border-rose-100/60 bg-white p-6 shadow-sm dark:border-rose-900/40 dark:bg-slate-900">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Ringkasan Aktivitas</h3>
                    <div class="mt-5 space-y-4">
                        <div class="flex items-center justify-between rounded-2xl bg-rose-50/80 p-4 dark:bg-rose-900/20">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-rose-500">Resep</p>
                                <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($user->recipes_count) }}</p>
                            </div>
                            <a href="{{ route('member.recipes.index', ['author' => $user->id]) }}" class="text-xs font-semibold text-rose-500 hover:text-rose-600">Lihat</a>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl bg-purple-50/80 p-4 dark:bg-purple-900/20">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-purple-500">Review</p>
                                <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($user->reviews_count) }}</p>
                            </div>
                            <a href="{{ route('admin.moderation.index') }}" class="text-xs font-semibold text-purple-500 hover:text-purple-600">Moderasi</a>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl bg-emerald-50/80 p-4 dark:bg-emerald-900/20">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-emerald-500">Galeri</p>
                                <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($user->galleries_count) }}</p>
                            </div>
                            <a href="{{ route('gallery.index', ['user' => $user->id]) }}" class="text-xs font-semibold text-emerald-500 hover:text-emerald-600">Lihat Galeri</a>
                        </div>
                    </div>

                    @if ($user->bio)
                        <div class="mt-6 rounded-2xl border border-rose-100/70 bg-white/80 p-4 text-sm text-slate-600 shadow-sm dark:border-rose-900/40 dark:bg-slate-900/60 dark:text-slate-300">
                            <h4 class="text-xs font-semibold uppercase tracking-wide text-rose-500">Bio</h4>
                            <p class="mt-2 leading-relaxed">{{ $user->bio }}</p>
                        </div>
                    @endif
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 rounded-3xl border border-rose-100/60 bg-white p-6 shadow-sm dark:border-rose-900/40 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Resep Terbaru</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Aktivitas resep yang paling mutakhir.</p>
                        </div>
                        <span class="text-xs font-semibold text-rose-500">{{ $recentRecipes->count() }} item</span>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse ($recentRecipes as $recipe)
                            <article class="rounded-2xl border border-rose-100/60 bg-white/80 p-4 shadow-sm dark:border-rose-900/40 dark:bg-slate-900/60">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="text-sm font-semibold text-slate-800 dark:text-white">{{ $recipe->title }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Diperbarui {{ optional($recipe->updated_at)->diffForHumans() }}</p>
                                    </div>
                                    <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-[11px] font-semibold {{ $recipe->is_published ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-600 dark:bg-rose-900/40 dark:text-rose-300' }}">
                                        {{ $recipe->is_published ? 'Dipublikasikan' : 'Draft' }}
                                    </span>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-rose-200 p-6 text-center text-sm text-slate-500 dark:border-rose-900/40 dark:text-slate-400">
                                Belum ada aktivitas resep terbaru.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-3xl border border-rose-100/60 bg-white p-6 shadow-sm dark:border-rose-900/40 dark:bg-slate-900">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Review Terakhir</h3>
                        <div class="mt-4 space-y-3">
                            @forelse ($recentReviews as $review)
                                <div class="rounded-2xl border border-rose-100/60 bg-white/80 p-4 text-sm shadow-sm dark:border-rose-900/40 dark:bg-slate-900/60">
                                    <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                        <span>Rating {{ $review->rating }}/5</span>
                                        <span class="uppercase tracking-wide {{ $review->moderation_status === 'approved' ? 'text-emerald-500' : 'text-rose-500' }}">{{ $review->moderation_status }}</span>
                                    </div>
                                    <p class="mt-2 text-slate-600 dark:text-slate-300">{{ Str::limit($review->comment, 120) ?: '—' }}</p>
                                    <p class="mt-2 text-[11px] uppercase tracking-wide text-rose-400">{{ optional($review->created_at)->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-dashed border-rose-200 p-6 text-center text-sm text-slate-500 dark:border-rose-900/40 dark:text-slate-400">
                                    Belum ada review terbaru.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-3xl border border-rose-100/60 bg-white p-6 shadow-sm dark:border-rose-900/40 dark:bg-slate-900">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Galeri Terakhir</h3>
                        <div class="mt-4 space-y-3">
                            @forelse ($recentGalleries as $gallery)
                                <div class="rounded-2xl border border-rose-100/60 bg-white/80 p-4 text-sm shadow-sm dark:border-rose-900/40 dark:bg-slate-900/60">
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-slate-800 dark:text-white">{{ $gallery->title }}</p>
                                        <span class="text-[11px] uppercase tracking-wide {{ $gallery->moderation_status === 'approved' ? 'text-emerald-500' : 'text-rose-500' }}">{{ $gallery->moderation_status }}</span>
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ optional($gallery->created_at)->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-dashed border-rose-200 p-6 text-center text-sm text-slate-500 dark:border-rose-900/40 dark:text-slate-400">
                                    Belum ada kiriman galeri terbaru.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            function handleBan(form) {
                const reason = prompt('Alasan pemblokiran (opsional):');
                if (reason === null) {
                    return false;
                }
                form.querySelector('input[name="reason"]').value = reason;
                return confirm('Yakin ingin memblokir akun ini?');
            }
        </script>
    @endpush
</x-app-layout>
