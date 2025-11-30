`<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 dark:text-slate-100">Panel Moderasi</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Tinjau dan moderasi kiriman galeri serta ulasan komunitas.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 dark:border-emerald-700 dark:bg-emerald-900/40 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                <form method="GET" class="grid gap-4 md:grid-cols-[2fr,auto] items-end">
                    <div>
                        <label for="search" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Cari konten atau penulis</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" class="mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900" placeholder="Judul, komentar, atau nama penulis">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-rose-500 text-white px-4 py-2 text-sm font-semibold shadow hover:bg-rose-600 transition">Terapkan</button>
                        <a href="{{ route('admin.moderation.index') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-sm text-rose-500 hover:bg-rose-50 transition">Reset</a>
                    </div>
                </form>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-3xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Pending Galeri</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-300">{{ $pendingGalleries->total() }} kiriman menunggu persetujuan.</p>
                </div>
                <div class="rounded-3xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Pending Review</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-300">{{ $pendingReviews->total() }} ulasan menunggu persetujuan.</p>
                </div>
            </div>

            <div class="grid gap-8 lg:grid-cols-2">
                <section class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Galeri Menunggu</h3>
                    </div>

                    <form method="POST" action="{{ route('admin.moderation.batch-galleries') }}" class="space-y-4">
                        @csrf
                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                            <span class="font-semibold text-slate-600 dark:text-slate-300">Aksi massal:</span>
                            <button name="action" value="approve" class="inline-flex items-center gap-2 rounded-full border border-emerald-300 px-3 py-1 font-semibold text-emerald-600 hover:bg-emerald-50 transition" onclick="return confirm('Setujui galeri terpilih?');">Setujui terpilih</button>
                            <button name="action" value="reject" class="inline-flex items-center gap-2 rounded-full border border-rose-300 px-3 py-1 font-semibold text-rose-600 hover:bg-rose-50 transition" onclick="return confirm('Tolak galeri terpilih?');">Tolak terpilih</button>
                            <textarea name="notes" rows="2" class="flex-1 rounded-xl border border-rose-100 dark:border-slate-800 dark:bg-slate-900 text-xs" placeholder="Catatan untuk semua galeri (opsional)"></textarea>
                        </div>

                        <div class="space-y-4">
                            @forelse ($pendingGalleries as $gallery)
                                <article class="rounded-3xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-start gap-3">
                                            <input type="checkbox" name="ids[]" value="{{ $gallery->id }}" class="mt-1 rounded border-rose-300 text-rose-500 focus:ring-rose-400" />
                                            <div>
                                                <h4 class="font-semibold text-slate-800 dark:text-white">{{ $gallery->title }}</h4>
                                                <p class="text-xs text-slate-500 dark:text-slate-300">oleh {{ $gallery->author->name }} @if($gallery->recipe) • Referensi <a href="{{ route('recipes.show', $gallery->recipe) }}" class="text-rose-500 hover:text-rose-600" target="_blank">{{ $gallery->recipe->title }}</a>@endif</p>
                                            </div>
                                        </div>
                                        @if($gallery->featured_at)
                                            <span class="inline-flex items-center text-xs font-semibold rounded-full bg-amber-100 text-amber-600 px-3 py-1">Pilihan Editor</span>
                                        @endif
                                    </div>
                                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 line-clamp-3">{{ $gallery->description }}</p>

                                    <form method="POST" action="{{ route('admin.moderation.galleries.approve', $gallery) }}" class="mt-4 flex flex-col gap-3">
                                        @csrf
                                        <textarea name="notes" rows="2" placeholder="Catatan moderator (opsional)" class="w-full rounded-xl border border-rose-100 dark:border-slate-800 dark:bg-slate-900 text-sm">{{ old('notes') }}</textarea>
                                        <div class="flex flex-wrap gap-3">
                                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500 text-white text-sm font-semibold shadow hover:bg-emerald-600">Setujui</button>
                                        </div>
                                    </form>

                                    <form method="POST" action="{{ route('admin.moderation.galleries.reject', $gallery) }}" class="mt-2">
                                        @csrf
                                        <input type="hidden" name="notes" value="{{ old('notes') }}">
                                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-full bg-rose-500 text-white text-sm font-semibold shadow hover:bg-rose-600">Tolak</button>
                                    </form>

                                    <div class="mt-4 flex gap-3">
                                        @if (!$gallery->featured_at)
                                            <form method="POST" action="{{ route('admin.moderation.galleries.feature', $gallery) }}">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full border border-amber-300 text-amber-600 text-xs font-semibold">Tandai Pilihan</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.moderation.galleries.unfeature', $gallery) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full border border-amber-300 text-amber-600 text-xs font-semibold">Hapus Pilihan</button>
                                            </form>
                                        @endif
                                    </div>
                                </article>
                            @empty
                                <p class="text-sm text-slate-500 dark:text-slate-300">Tidak ada galeri menunggu.</p>
                            @endforelse

                            {{ $pendingGalleries->links() }}
                        </div>
                    </form>
                </section>

                <section class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Review Menunggu</h3>
                    </div>

                    <form method="POST" action="{{ route('admin.moderation.batch-reviews') }}" class="space-y-4">
                        @csrf
                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                            <span class="font-semibold text-slate-600 dark:text-slate-300">Aksi massal:</span>
                            <button name="action" value="approve" class="inline-flex items-center gap-2 rounded-full border border-emerald-300 px-3 py-1 font-semibold text-emerald-600 hover:bg-emerald-50 transition" onclick="return confirm('Setujui review terpilih?');">Setujui</button>
                            <button name="action" value="reject" class="inline-flex items-center gap-2 rounded-full border border-rose-300 px-3 py-1 font-semibold text-rose-600 hover:bg-rose-50 transition" onclick="return confirm('Tolak review terpilih?');">Tolak</button>
                            <button name="action" value="hide" class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-3 py-1 font-semibold text-slate-500 hover:bg-slate-100 transition" onclick="return confirm('Sembunyikan review terpilih?');">Sembunyikan</button>
                            <button name="action" value="restore" class="inline-flex items-center gap-2 rounded-full border border-emerald-200 px-3 py-1 font-semibold text-emerald-600 hover:bg-emerald-50 transition" onclick="return confirm('Tampilkan review terpilih?');">Tampilkan</button>
                            <textarea name="notes" rows="2" class="flex-1 rounded-xl border border-rose-100 dark:border-slate-800 dark:bg-slate-900 text-xs" placeholder="Catatan untuk semua review (opsional)"></textarea>
                        </div>

                        <div class="space-y-4">
                            @forelse ($pendingReviews as $review)
                                <article class="rounded-3xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-start gap-3">
                                            <input type="checkbox" name="ids[]" value="{{ $review->id }}" class="mt-1 rounded border-rose-300 text-rose-500 focus:ring-rose-400" />
                                            <div>
                                                <h4 class="font-semibold text-slate-800 dark:text-white">Rating {{ $review->rating }}/5</h4>
                                                <p class="text-xs text-slate-500 dark:text-slate-300">oleh {{ $review->author->name }} • <a href="{{ route('recipes.show', $review->recipe) }}" class="text-rose-500 hover:text-rose-600" target="_blank">{{ $review->recipe->title }}</a></p>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">{{ $review->comment }}</p>

                                    <form method="POST" action="{{ route('admin.moderation.reviews.approve', $review) }}" class="mt-4 flex flex-col gap-3">
                                        @csrf
                                    <textarea name="notes" rows="2" placeholder="Catatan moderator (opsional)" class="w-full rounded-xl border border-rose-100 dark:border-slate-800 dark:bg-slate-900 text-sm">{{ old('notes') }}</textarea>
                                    <div class="flex flex-wrap gap-3">
                                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500 text-white text-sm font-semibold shadow hover:bg-emerald-600">Setujui</button>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('admin.moderation.reviews.reject', $review) }}" class="mt-2">
                                    @csrf
                                    <input type="hidden" name="notes" value="{{ old('notes') }}">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 rounded-full bg-rose-500 text-white text-sm font-semibold shadow hover:bg-rose-600">Tolak & Sembunyikan</button>
                                </form>

                                    <div class="mt-4 flex gap-3 text-xs">
                                        <form method="POST" action="{{ route('admin.moderation.reviews.hide', $review) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full border border-slate-300 text-slate-500">Sembunyikan</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.moderation.reviews.restore', $review) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full border border-emerald-300 text-emerald-600">Tampilkan</button>
                                        </form>
                                    </div>
                                </article>
                            @empty
                                <p class="text-sm text-slate-500 dark:text-slate-300">Tidak ada review menunggu.</p>
                            @endforelse

                            {{ $pendingReviews->links() }}
                        </div>
                    </form>
                </section>
            </div>

            <div class="grid gap-8 lg:grid-cols-2">
                <section class="space-y-4">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Aktivitas Galeri Terbaru</h3>
                    <div class="space-y-3 text-sm text-slate-500 dark:text-slate-300">
                        @forelse ($recentGalleryActions as $item)
                            <div class="rounded-2xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
                                <p><span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item->moderator->name ?? 'Moderator tidak dikenal' }}</span> memoderasi <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item->title }}</span></p>
                                <p class="text-xs">Status: <span class="uppercase text-rose-500">{{ $item->moderation_status }}</span> • {{ $item->updated_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <p>Tidak ada aktivitas.</p>
                        @endforelse
                    </div>
                </section>

                <section class="space-y-4">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Aktivitas Review Terbaru</h3>
                    <div class="space-y-3 text-sm text-slate-500 dark:text-slate-300">
                        @forelse ($recentReviewActions as $item)
                            <div class="rounded-2xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-4">
                                <p><span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item->moderator->name ?? 'Moderator tidak dikenal' }}</span> menangani review di <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item->recipe->title }}</span></p>
                                <p class="text-xs">Status: <span class="uppercase text-rose-500">{{ $item->moderation_status }}</span> • {{ $item->updated_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <p>Tidak ada aktivitas.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
