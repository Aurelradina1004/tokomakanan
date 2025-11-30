<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-2">
                <span class="badge-soft">Dashboard Member</span>
                <h2 class="text-3xl font-heading text-plum-700 dark:text-ivory">Kelola Resep Kamu</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300 max-w-xl">
                    Pantau performa resep, kelola ulasan, dan kembangkan koleksi dessert andalanmu.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <a href="{{ route('recipes.index') }}" class="btn-secondary">Lihat Halaman Publik</a>
                <a href="{{ route('member.recipes.create') }}" class="btn-primary">Tambah Resep Baru</a>
            </div>
        </div>
    </x-slot>

    <div class="bg-ivory dark:bg-midnight py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <!-- Success Message -->
            @if (session('status'))
                <div class="card-soft border border-mint/40 bg-mint/10 px-5 py-4 text-sm text-emerald-700 dark:text-mint flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.293 7.293a1 1 0 00-1.414 1.414L10 12.414l2.293-2.293a1 1 0 001.414 1.414L11.414 10l-2.293 2.293a1 1 0 001.414 1.414L10 12.414l-2.293-2.293a1 1 0 00-1.414 1.414z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Filter and Search Section -->
            <div class="card-soft p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div class="flex-1">
                        <label class="relative block">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-rose-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" placeholder="Cari resep berdasarkan judul atau kategori" class="w-full rounded-full bg-white/80 dark:bg-plum-800/60 pl-12 pr-4 py-3 text-sm text-slate-600 dark:text-ivory shadow-soft focus:outline-none focus:ring-2 focus:ring-rose-300" />
                        </label>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <select class="rounded-full bg-white/80 dark:bg-plum-800/60 px-4 py-2 text-sm text-slate-600 dark:text-ivory shadow-sm focus:outline-none focus:ring-2 focus:ring-rose-300">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <select class="rounded-full bg-white/80 dark:bg-plum-800/60 px-4 py-2 text-sm text-slate-600 dark:text-ivory shadow-sm focus:outline-none focus:ring-2 focus:ring-rose-300">
                            <option value="">Semua Status</option>
                            <option value="published">Dipublikasikan</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 text-white text-xl">📚</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Total Resep</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['total'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-teal-400 text-white text-xl">✅</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Dipublikasi</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['published'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-400 text-white text-xl">📝</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Draft</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['drafts'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-pink-400 text-white text-xl">👀️</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Total Tayangan</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total_views']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-teal-400 text-white text-xl">💾</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Total Disimpan</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total_saves']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-sky-400 text-white text-xl">💬</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Total Ulasan</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total_comments']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-rose-400 to-orange-400 text-white text-xl">🔥</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Engagement Rate</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['engagement_rate'] }}<span class="text-base font-semibold">%</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Analytics -->
            <div class="grid gap-6 lg:grid-cols-5">
                <div class="lg:col-span-3 card-soft p-6">
                    @php
                        $viewsLabels = $analytics['views']['labels'] ?? [];
                        $viewsDataset = $analytics['views']['dataset'] ?? [];
                        $totalViewsLastMonths = collect($viewsDataset)->sum();
                        $bestMonthViews = collect($viewsDataset)->max();
                        $bestMonthLabel = $bestMonthViews && isset($viewsLabels[array_search($bestMonthViews, $viewsDataset)])
                            ? $viewsLabels[array_search($bestMonthViews, $viewsDataset)]
                            : null;
                    @endphp
                    <div class="flex flex-col gap-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-heading text-plum-700 dark:text-ivory">Ringkasan Tayangan 6 Bulan</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Data terbaru dari resep yang sudah dipublikasikan.</p>
                            </div>
                            <div class="rounded-full bg-rose-100/70 dark:bg-plum-800/40 px-3 py-1 text-xs font-semibold text-rose-500">
                                {{ number_format($totalViewsLastMonths) }} tayangan
                            </div>
                        </div>

                        @if ($bestMonthLabel)
                            <div class="rounded-2xl bg-gradient-to-r from-pink-100 via-rose-100 to-amber-100 dark:from-plum-800/60 dark:via-plum-700/50 dark:to-amber-900/30 p-4">
                                <p class="text-xs uppercase tracking-wide text-rose-500 dark:text-rose-300">Performa Terbaik</p>
                                <p class="mt-1 text-sm font-semibold text-plum-700 dark:text-ivory">{{ $bestMonthLabel }}</p>
                                <p class="text-sm text-slate-600 dark:text-slate-300">{{ number_format($bestMonthViews) }} tayangan dalam sebulan.</p>
                            </div>
                        @endif

                        <div class="grid sm:grid-cols-2 gap-3">
                            @foreach ($viewsLabels as $index => $label)
                                <div class="rounded-2xl border border-rose-100/60 dark:border-plum-800/50 bg-white/90 dark:bg-midnight/70 px-4 py-3 flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-slate-400 dark:text-slate-500">{{ $label }}</p>
                                        <p class="text-sm font-semibold text-slate-700 dark:text-ivory">{{ number_format($viewsDataset[$index] ?? 0) }} tayangan</p>
                                    </div>
                                    <div class="text-rose-400 dark:text-rose-300 text-lg">
                                        {{ $viewsDataset[$index] > 0 ? '▲' : '–' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="card-soft p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-heading text-plum-700 dark:text-ivory">Distribusi Audiens</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Insigh lokasi viewer akan tampil di sini.</p>
                            </div>
                            <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h2l.4 2M7 13h10l3.6-7H5.4M7 13L5.4 7M7 13l-2 9m5-9v9m0-9h8m3 0l-2 9m-9-9l-2 9" />
                                </svg>
                                coming soon
                            </span>
                        </div>
                        <div class="h-48 rounded-2xl bg-white/70 dark:bg-plum-800/40 flex items-center justify-center text-sm text-slate-500 dark:text-slate-300">
                            Data lokasi viewer belum tersedia.
                        </div>
                    </div>

                    <div class="card-soft p-6">
                        <h3 class="text-lg font-heading text-plum-700 dark:text-ivory mb-3">Insight Singkat</h3>
                        <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
                            <li class="flex items-start gap-2">
                                <span class="text-pink-500 mt-0.5">•</span>
                                <span>Pertahankan engagement rate di atas 5% untuk menjaga resep tetap populer.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pink-500 mt-0.5">•</span>
                                <span>Bagikan resep dengan performa terbaik ke media sosial untuk tambahan traffic.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-pink-500 mt-0.5">•</span>
                                <span>Tambahkan foto dan tips unik agar pembaca lebih tertarik untuk menyimpan resep.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Recipes Table -->
            <div class="card-soft overflow-hidden">
                <table class="min-w-full divide-y divide-rose-100/60 dark:divide-plum-800/60">
                    <thead class="bg-rose-50/60 dark:bg-plum-800/40">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-wider">Resep</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-wider">Tayangan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-wider">Ulasan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-100/60 dark:divide-plum-800/60">
                        @forelse ($recipes as $recipe)
                            <tr class="hover:bg-rose-50/60 dark:hover:bg-plum-800/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($recipe->cover_image_path)
                                            <img src="{{ Storage::url($recipe->cover_image_path) }}" alt="{{ $recipe->title }}" class="w-12 h-12 rounded-lg object-cover">
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-pink-200 to-purple-200 flex items-center justify-center text-2xl">🍰</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <a href="{{ route('member.recipes.edit', $recipe) }}" class="text-sm font-semibold text-plum-700 dark:text-ivory hover:text-gradient-rose transition-colors">{{ $recipe->title }}</a>
                                        <div class="flex items-center gap-2 mt-2">
                                            @if ($recipe->is_published)
                                                <span class="badge-soft bg-mint/30 text-emerald-600 dark:bg-mint/20 dark:text-mint">Publikasi</span>
                                            @else
                                                <span class="badge-soft bg-slate-100 text-slate-500 dark:bg-plum-800/40 dark:text-slate-300">Draft</span>
                                            @endif
                                            <span class="text-xs text-slate-400 dark:text-slate-500">Diubah {{ $recipe->updated_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-slate-500 dark:text-slate-400">{{ number_format($recipe->view_count) }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-slate-500 dark:text-slate-400">{{ $recipe->reviews_count }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('member.recipes.edit', $recipe) }}" class="btn-secondary px-4 py-1.5 text-xs">Edit</a>
                                        <form action="{{ route('member.recipes.destroy', $recipe) }}" method="POST" onsubmit="return confirm('Hapus resep ini?');" class="inline-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-secondary px-4 py-1.5 text-xs">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="space-y-3 text-slate-500 dark:text-slate-300">
                                        <span class="text-4xl">🍨</span>
                                        <p class="font-medium">Belum ada resep</p>
                                        <p class="text-sm">Mulai berbagi karya manis pertama kamu dengan komunitas.</p>
                                        <a href="{{ route('member.recipes.create') }}" class="btn-primary inline-flex">Buat Resep Pertama</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-10 flex justify-center">
                {{ $recipes->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</x-app-layout>