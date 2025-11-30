<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-2">
                <span class="badge-soft">Manajemen Komunitas</span>
                <h2 class="text-3xl font-heading text-plum-700 dark:text-ivory">Interaksi & Ulasan</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300 max-w-xl">Kelola feedback pembaca, balas ulasan dengan cepat, dan jaga hubungan dengan komunitas.</p>
            </div>
            <a href="{{ route('member.recipes.index') }}" class="btn-secondary">Kembali ke Dashboard</a>
        </div>
    </x-slot>

    <div class="bg-ivory dark:bg-midnight py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            @if (session('status'))
                <div class="card-soft border border-mint/40 bg-mint/10 px-5 py-4 text-sm text-emerald-700 dark:text-mint flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.293 8.879a1 1 0 00-1.414 1.414L9 13.414l4.707-4.707z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Stats -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 text-white text-xl">📨</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Total Ulasan</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-teal-400 text-white text-xl">✅</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Sudah Dibalas</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['with_reply']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-400 text-white text-xl">🕒</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Menunggu Balasan</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['without_reply']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-soft p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-sky-400 to-indigo-400 text-white text-xl">⭐</span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Rata-rata Rating</p>
                            <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['average_rating'], 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Table -->
            <div class="card-soft overflow-hidden">
                <table class="min-w-full divide-y divide-rose-100/60 dark:divide-plum-800/60">
                    <thead class="bg-rose-50/70 dark:bg-plum-800/40">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-[0.2em]">Resep</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-[0.2em]">Pengulas</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-[0.2em]">Rating</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-[0.2em]">Komentar</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-plum-600 dark:text-rose-200 uppercase tracking-[0.2em]">Balasan Penulis</th>
                            <th scope="col" class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-100/60 dark:divide-plum-800/60">
                        @forelse ($reviews as $review)
                            <tr class="hover:bg-rose-50/70 dark:hover:bg-plum-800/30 transition-colors">
                                <td class="px-6 py-4 align-top">
                                    <div class="flex flex-col">
                                        <a href="{{ route('recipes.show', $review->recipe) }}" class="text-sm font-semibold text-plum-700 dark:text-ivory hover:text-gradient-rose">{{ $review->recipe->title }}</a>
                                        <span class="text-xs text-slate-400">{{ $review->created_at->translatedFormat('d M Y, H:i') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div>
                                        <p class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ $review->author->name ?? 'Pengguna' }}</p>
                                        <p class="text-xs text-slate-400">{{ $review->author->email ?? '-' }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="flex items-center gap-1 text-amber-500">
                                        @for ($i = 0; $i < 5; $i++)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="{{ $i < $review->rating ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.178c.969 0 1.371 1.24.588 1.81l-3.385 2.46a1 1 0 00-.364 1.118l1.286 3.966c.3.922-.755 1.688-1.54 1.118l-3.385-2.46a1 1 0 00-1.176 0l-3.385 2.46c-.784.57-1.838-.197-1.539-1.118l1.285-3.966a1 1 0 00-.363-1.118l-3.386-2.46c-.783-.57-.38-1.81.588-1.81h4.179a1 1 0 00.95-.69l1.286-3.967z" />
                                            </svg>
                                        @endfor
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <p class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-line">{{ $review->comment ?? 'Tidak ada komentar.' }}</p>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    @if ($review->author_reply)
                                        <div class="space-y-1">
                                            <p class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-line">{{ $review->author_reply }}</p>
                                            <span class="text-xs text-slate-400">Dibalas {{ $review->author_replied_at?->diffForHumans() }}</span>
                                        </div>
                                    @else
                                        <span class="badge-soft bg-slate-100 text-slate-500 dark:bg-plum-800/40 dark:text-slate-300">Belum ada balasan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div x-data="{ open: false }" class="relative">
                                        <button @click="open = !open" class="btn-secondary px-4 py-1.5 text-xs">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v9a2 2 0 01-2 2H7l-4 4V10a2 2 0 012-2h2" />
                                            </svg>
                                            Balas
                                        </button>

                                        <div x-show="open" x-transition @click.away="open = false" class="absolute right-0 z-30 mt-2 w-72 card-soft p-0">
                                            <form method="POST" action="{{ route('member.reviews.reply', $review) }}" class="p-4 space-y-3">
                                                @csrf
                                                <div>
                                                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-300">Balasan Kamu</label>
                                                    <textarea name="reply" rows="3" class="mt-1 w-full rounded-xl border border-rose-200 dark:border-plum-700 bg-white/90 dark:bg-plum-900/40 text-slate-800 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-rose-300 focus:border-transparent" required>{{ old('reply') }}</textarea>
                                                </div>
                                                <div class="flex items-center justify-between text-xs text-slate-400">
                                                    <span>Balasan akan terlihat oleh pengulas.</span>
                                                    <button type="submit" class="btn-primary px-4 py-1.5 text-xs">
                                                        Kirim
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <div class="flex flex-col items-center gap-3 text-slate-500 dark:text-slate-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01m-6 4h.01M12 14h.01m6-10H6a2 2 0 00-2 2v12a2 2 0 002 2h8l4 4V6a2 2 0 00-2-2z" />
                                        </svg>
                                        <p class="font-medium">Belum ada ulasan untuk dibalas</p>
                                        <p class="text-sm">Ajak pembaca meninggalkan review dengan membagikan resep kamu.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex justify-center">
                {{ $reviews->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</x-app-layout>
