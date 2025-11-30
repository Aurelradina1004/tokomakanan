@php
    use Illuminate\Support\Str;

    $user = auth()->user();

    $viewDataset = collect($viewsPerMonth['dataset'] ?? []);
    $viewLabels = collect($viewsPerMonth['labels'] ?? []);
    $maxViews = max($viewDataset->max() ?? 0, 1);

    $statCards = [
        [
            'label' => 'Total Resep',
            'value' => number_format($stats['total'] ?? 0),
            'description' => 'Semua resep yang sudah kamu buat.',
            'icon' => 'M3 12l2-2m0 0l7-7 7 7m-9 5v6',
            'accent' => 'from-pink-500 to-purple-500',
        ],
        [
            'label' => 'Resep Publik',
            'value' => number_format($stats['published'] ?? 0),
            'description' => 'Resep yang sudah tayang di komunitas.',
            'icon' => 'M5 13l4 4L19 7',
            'accent' => 'from-emerald-500 to-teal-500',
        ],
        [
            'label' => 'Rata-rata Rating',
            'value' => number_format($stats['average_rating'] ?? 0, 1) . ' / 5',
            'description' => 'Skor dari ulasan pembaca.',
            'icon' => 'M12 17l-5.878 3.09 1.122-6.545L2.488 8.91l6.562-.954L12 2l2.95 5.956 6.562.954-4.756 4.635 1.122 6.545z',
            'accent' => 'from-amber-500 to-orange-500',
        ],
        [
            'label' => 'Engagement Rate',
            'value' => number_format($stats['engagement_rate'] ?? 0, 1) . '%',
            'description' => 'Perbandingan simpan & komentar terhadap view.',
            'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'accent' => 'from-sky-500 to-indigo-500',
        ],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-pink-200">Selamat datang kembali</p>
                <h2 class="text-2xl font-bold text-white">Halo, {{ $user->name }}! 👋</h2>
                <p class="text-sm text-pink-100/80">Pantau performa resep dan aktivitas komunitasmu lewat ringkasan berikut.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('member.recipes.create') }}" class="inline-flex items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-sm font-semibold text-pink-600 shadow hover:bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Resep Baru
                </a>
                <a href="{{ route('member.recipes.index') }}" class="inline-flex items-center gap-2 rounded-full border border-white/60 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Kelola Resep
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-10 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($statCards as $card)
                    <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-white/90 p-5 shadow-lg shadow-pink-500/10 backdrop-blur dark:border-pink-900/40 dark:bg-slate-900">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $card['accent'] }}"></div>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ $card['label'] }}</p>
                                <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-white">{{ $card['value'] }}</p>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $card['description'] }}</p>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br {{ $card['accent'] }} text-white shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}" />
                                </svg>
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>

            <section class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 rounded-3xl border border-pink-100/60 bg-white p-6 shadow-sm dark:border-pink-900/40 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Ringkasan Insight Resep</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Lihat pencapaian utama dan rekomendasi aksi cepat.</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl bg-pink-50/80 p-4 text-center shadow-sm dark:bg-pink-900/20">
                            <p class="text-xs font-semibold uppercase tracking-wide text-pink-500">Total View</p>
                            <p class="mt-2 text-2xl font-bold text-pink-600 dark:text-pink-300">{{ number_format($stats['total_views'] ?? 0) }}</p>
                            <p class="mt-1 text-[11px] text-pink-500/80">Akumulasi semua resep</p>
                        </div>
                        <div class="rounded-2xl bg-purple-50/80 p-4 text-center shadow-sm dark:bg-purple-900/20">
                            <p class="text-xs font-semibold uppercase tracking-wide text-purple-500">Disimpan</p>
                            <p class="mt-2 text-2xl font-bold text-purple-600 dark:text-purple-300">{{ number_format($stats['total_saves'] ?? 0) }}</p>
                            <p class="mt-1 text-[11px] text-purple-500/80">Pengguna yang menyimpan resep</p>
                        </div>
                        <div class="rounded-2xl bg-rose-50/80 p-4 text-center shadow-sm dark:bg-rose-900/20">
                            <p class="text-xs font-semibold uppercase tracking-wide text-rose-500">Komentar</p>
                            <p class="mt-2 text-2xl font-bold text-rose-600 dark:text-rose-300">{{ number_format($stats['total_comments'] ?? 0) }}</p>
                            <p class="mt-1 text-[11px] text-rose-500/80">Total interaksi review</p>
                        </div>
                    </div>

                    @php
                        $highlightRecipe = $topRecipes->first();
                    @endphp

                    <div class="mt-6 rounded-2xl border border-pink-100/70 bg-white/80 p-5 shadow-sm dark:border-pink-900/40 dark:bg-slate-900">
                        <h4 class="text-sm font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Sorotan</h4>
                        @if ($highlightRecipe)
                            <p class="mt-2 text-base font-semibold text-slate-800 dark:text-white">{{ $highlightRecipe->title }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                {{ number_format($highlightRecipe->view_count ?? 0) }} view • {{ number_format($highlightRecipe->saved_by_count ?? 0) }} simpan • Rating {{ number_format($highlightRecipe->average_rating ?? 0, 1) }}
                            </p>
                        @else
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Belum ada data performa karena kamu belum mempublikasikan resep.</p>
                        @endif

                        <ul class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-pink-500"></span>
                                <span>Bagikan resep baru atau update foto untuk menjaga visibilitas profil kamu.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-purple-500"></span>
                                <span>Promosikan resep terpopuler di media sosial untuk mendorong simpanan dan komentar.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-rose-500"></span>
                                <span>Respon ulasan terbaru agar engagement terus naik.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="flex h-full flex-col gap-4">
                    <div class="rounded-3xl border border-pink-100/60 bg-white p-6 shadow-sm dark:border-pink-900/40 dark:bg-slate-900">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Aktivitas Terbaru</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Ringkasan notifikasi penting.</p>

                        <div class="mt-4 space-y-3">
                            @forelse ($notifications as $notification)
                                <div class="flex items-start gap-3 rounded-2xl border border-pink-100/50 bg-white/80 p-3 shadow-sm dark:border-pink-900/40 dark:bg-slate-800">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-pink-500 to-purple-500 text-sm font-semibold text-white">
                                        {{ $notification['initials'] }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $notification['title'] }}</p>
                                        @if ($notification['message'])
                                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ Str::limit($notification['message'], 80) }}</p>
                                        @endif
                                        <p class="mt-1 text-[11px] uppercase tracking-wide text-pink-500">{{ $notification['timestamp'] }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-dashed border-pink-200 p-6 text-center text-sm text-slate-500 dark:border-pink-900/40 dark:text-slate-400">
                                    Belum ada notifikasi terbaru.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    @if ($adminSnapshot)
                        <div class="rounded-3xl border border-amber-200 bg-gradient-to-br from-amber-50 via-pink-50 to-white p-6 shadow-sm dark:border-amber-900/50 dark:from-amber-950 dark:via-purple-950 dark:to-slate-950">
                            <h3 class="text-lg font-semibold text-amber-700 dark:text-amber-300">Moderasi Cepat</h3>
                            <p class="text-xs text-amber-600/80 dark:text-amber-200/70">Cek konten yang menunggu persetujuan.</p>

                            <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
                                <div class="rounded-2xl bg-white/70 p-4 text-center shadow-sm dark:bg-slate-900/60">
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-amber-500">Galeri Pending</dt>
                                    <dd class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-300">{{ $adminSnapshot['pending_galleries'] }}</dd>
                                </div>
                                <div class="rounded-2xl bg-white/70 p-4 text-center shadow-sm dark:bg-slate-900/60">
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-amber-500">Review Pending</dt>
                                    <dd class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-300">{{ $adminSnapshot['pending_reviews'] }}</dd>
                                </div>
                            </dl>

                            <div class="mt-4 flex items-center justify-between gap-3 text-xs font-semibold">
                                <a href="{{ route('admin.moderation.index') }}" class="flex-1 rounded-full bg-amber-500 px-4 py-2 text-center text-white shadow hover:bg-amber-600">Buka Panel Moderasi</a>
                                <a href="{{ route('notifications.index') }}" class="flex-1 rounded-full border border-amber-300 px-4 py-2 text-center text-amber-600 hover:bg-amber-100">Notifikasi</a>
                            </div>
                        </div>
                    @endif
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl border border-pink-100/60 bg-white p-6 shadow-sm dark:border-pink-900/40 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Resep Terbaru</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Resep yang terakhir kamu update atau unggah.</p>
                        </div>
                        <a href="{{ route('member.recipes.index') }}" class="text-xs font-semibold text-pink-500 hover:text-pink-600">Lihat semua</a>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse ($recentRecipes as $recipe)
                            <article class="rounded-2xl border border-pink-100/70 bg-white/80 p-4 shadow-sm dark:border-pink-900/40 dark:bg-slate-800">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="text-sm font-semibold text-slate-800 dark:text-white">{{ $recipe->title }}</h4>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $recipe->updated_at?->diffForHumans() }}</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-pink-100 px-2 py-1 text-[11px] font-semibold text-pink-600 dark:bg-pink-900/30 dark:text-pink-300">
                                        {{ $recipe->is_published ? 'Dipublikasikan' : 'Draft' }}
                                    </span>
                                </div>
                                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ Str::limit($recipe->summary ?? 'Belum ada ringkasan', 120) }}</p>
                                <div class="mt-3 flex flex-wrap items-center gap-3 text-[11px] uppercase tracking-wide text-slate-400 dark:text-slate-500">
                                    <span>View: {{ number_format($recipe->view_count ?? 0) }}</span>
                                    <span>Simpan: {{ number_format($recipe->saved_by_count ?? 0) }}</span>
                                    <span>Komentar: {{ number_format($recipe->reviews_count ?? 0) }}</span>
                                    @if ($recipe->average_rating)
                                        <span>Rating: {{ number_format($recipe->average_rating, 1) }}</span>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-pink-200 p-6 text-center text-sm text-slate-500 dark:border-pink-900/40 dark:text-slate-400">
                                Belum ada resep yang dibuat. Mulai dengan menambahkan kreasi terbaru kamu.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl border border-pink-100/60 bg-white p-6 shadow-sm dark:border-pink-900/40 dark:bg-slate-900">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Resep Terpopuler</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Top perform berdasarkan jumlah view.</p>

                    <div class="mt-4 space-y-3">
                        @forelse ($topRecipes as $recipe)
                            <div class="flex items-center justify-between gap-4 rounded-2xl border border-pink-100/70 bg-white/80 p-4 shadow-sm dark:border-pink-900/40 dark:bg-slate-800">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $recipe->title }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ number_format($recipe->view_count ?? 0) }} view • Rating {{ number_format($recipe->average_rating ?? 0, 1) }}</p>
                                </div>
                                <a href="{{ route('recipes.show', $recipe) }}" target="_blank" class="inline-flex items-center gap-1 rounded-full bg-pink-500 px-3 py-1 text-xs font-semibold text-white shadow hover:bg-pink-600">
                                    Lihat
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </a>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-pink-200 p-6 text-center text-sm text-slate-500 dark:border-pink-900/40 dark:text-slate-400">
                                Statistik populer akan tampil setelah resep kamu mulai dilihat pembaca.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
