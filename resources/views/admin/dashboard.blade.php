<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 dark:text-slate-100">Dashboard Admin</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Ringkasan metrik Dapur Manis dan aktivitas terbaru.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.dashboard.export.csv') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-500 hover:bg-rose-50 transition">
                    📄 Unduh CSV
                </a>
                <a href="{{ route('admin.dashboard.export.pdf') }}" class="inline-flex items-center gap-2 rounded-full bg-rose-500 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-rose-200/60 hover:bg-rose-600 transition">
                    🖨️ Unduh PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <x-admin.stat-card title="Total Pengguna" :value="$usersTotal" subtitle="Pengguna terdaftar" icon="👥" />
                <x-admin.stat-card title="Pengguna Baru" :value="$newUsers" subtitle="7 hari terakhir" icon="✨" />
                <x-admin.stat-card title="Total Resep" :value="$recipesTotal" subtitle="Draft: $recipesDraft" icon="📘" />
                <x-admin.stat-card title="Total Tayangan" :value="$totalViews" subtitle="Semua resep" icon="📈" />
                <x-admin.stat-card title="Retensi" :value="number_format($retentionRate, 1) . '%'" subtitle="Login kembali 7 hari" icon="🔁" />
            </section>

            <section class="grid gap-8 lg:grid-cols-[2fr,1fr]">
                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Sebaran Negara Pengguna</h3>
                    <canvas id="userGeoMap" class="mt-6"></canvas>
                    <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">Data berdasarkan kode negara yang diisi pengguna.</p>
                </div>

                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">10 Negara Teratas</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        @forelse ($topCountries as $country)
                            <li class="flex items-center justify-between">
                                <span>{{ $country->code }}</span>
                                <span class="font-semibold">{{ number_format($country->total) }}</span>
                            </li>
                        @empty
                            <li class="text-slate-500">Belum ada data negara.</li>
                        @endforelse
                    </ul>
                </div>
            </section>

            <section class="grid gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Distribusi Pengguna</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        @foreach ($usersByRole as $role => $count)
                            <li class="flex items-center justify-between">
                                <span class="capitalize">{{ $role }}</span>
                                <span class="font-semibold">{{ $count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Ringkasan Moderasi</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        <li class="flex items-center justify-between">
                            <span>Galeri pending</span>
                            <span class="font-semibold">{{ $pendingGalleries }}</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <span>Review pending</span>
                            <span class="font-semibold">{{ $pendingReviews }}</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <span>Galeri featured</span>
                            <span class="font-semibold">{{ $featuredGalleryCount }}</span>
                        </li>
                    </ul>
                </div>
            </section>

            <section class="grid gap-8 xl:grid-cols-3">
                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Grafik Pengguna per Role</h3>
                    <canvas id="userRoleChart" class="mt-6"></canvas>
                </div>

                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Status Moderasi</h3>
                    <canvas id="moderationChart" class="mt-6"></canvas>
                </div>

                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Pertumbuhan 8 Minggu</h3>
                    <canvas id="growthChart" class="mt-6"></canvas>
                </div>
            </section>

            <section class="grid gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Top Resep</h3>
                    </div>
                    <table class="mt-4 w-full text-sm text-slate-600 dark:text-slate-300">
                        <thead class="text-xs uppercase text-slate-400">
                            <tr>
                                <th class="text-left pb-2">Resep</th>
                                <th class="text-right pb-2">Views</th>
                                <th class="text-right pb-2">Rating</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rose-100/60 dark:divide-slate-800">
                            @forelse ($topRecipes as $recipe)
                                <tr>
                                    <td class="py-2 font-semibold text-slate-800 dark:text-white">{{ $recipe->title }}</td>
                                    <td class="py-2 text-right">{{ $recipe->view_count }}</td>
                                    <td class="py-2 text-right">{{ number_format($recipe->average_rating, 1) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 text-center text-slate-500">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Resep Terbaru</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        @forelse ($recentRecipes as $recipe)
                            <li class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $recipe->title }}</p>
                                    <p class="text-xs text-slate-400">{{ $recipe->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="text-xs uppercase px-2 py-1 rounded-full {{ $recipe->is_published ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-200 text-slate-600' }}">{{ $recipe->is_published ? 'Published' : 'Draft' }}</span>
                            </li>
                        @empty
                            <li class="text-slate-500">Tidak ada data.</li>
                        @endforelse
                    </ul>
                </div>
            </section>

            <section class="grid gap-8 lg:grid-cols-2">
                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Galeri Pending > 2 Hari</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        @forelse ($latePendingGalleries as $gallery)
                            <li class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $gallery->title }}</p>
                                    <p class="text-xs text-slate-400">oleh {{ $gallery->author->name }} • {{ $gallery->created_at->diffForHumans() }}</p>
                                </div>
                                <a href="{{ route('admin.moderation.index') }}" class="text-xs text-rose-500 hover:text-rose-600">Moderasi</a>
                            </li>
                        @empty
                            <li class="text-slate-500">Tidak ada.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Review Pending > 2 Hari</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                        @forelse ($latePendingReviews as $review)
                            <li class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $review->author->name }} ({{ $review->rating }}/5)</p>
                                    <p class="text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                                <a href="{{ route('admin.moderation.index') }}" class="text-xs text-rose-500 hover:text-rose-600">Moderasi</a>
                            </li>
                        @empty
                            <li class="text-slate-500">Tidak ada.</li>
                        @endforelse
                    </ul>
                </div>
            </section>

            <section class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Aktivitas Moderasi Terbaru</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                    @forelse ($recentModeration as $item)
                        <li class="flex items-center justify-between">
                            <div>
                                <p><span class="font-semibold text-slate-800 dark:text-white">{{ $item->moderator->name ?? 'Moderator' }}</span> memperbarui <span class="font-semibold text-slate-800 dark:text-white">{{ $item->title ?? $item->recipe->title }}</span></p>
                                <p class="text-xs text-slate-400">Status: {{ strtoupper($item->moderation_status ?? '-') }} • {{ $item->updated_at->diffForHumans() }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="text-slate-500">Belum ada aktivitas.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
        <script>
            const userRoleCtx = document.getElementById('userRoleChart');
            if (userRoleCtx) {
                new Chart(userRoleCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json(array_keys($usersByRole->toArray())),
                        datasets: [{
                            data: @json(array_values($usersByRole->toArray())),
                            backgroundColor: ['#fb7185', '#facc15', '#38bdf8'],
                            borderWidth: 0,
                        }],
                    },
                    options: {
                        plugins: {
                            legend: { position: 'bottom' },
                        },
                    },
                });
            }

            const moderationCtx = document.getElementById('moderationChart');
            if (moderationCtx) {
                const galleryCounts = @json($galleryCounts->toArray());
                const reviewCounts = @json($reviewCounts->toArray());
                const labels = Array.from(new Set([
                    ...Object.keys(galleryCounts),
                    ...Object.keys(reviewCounts),
                ]));

                new Chart(moderationCtx, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Galeri',
                                data: labels.map(label => galleryCounts[label] ?? 0),
                                backgroundColor: '#fb7185',
                            },
                            {
                                label: 'Review',
                                data: labels.map(label => reviewCounts[label] ?? 0),
                                backgroundColor: '#38bdf8',
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                },
                            },
                        },
                    },
                });
            }

            const growthCtx = document.getElementById('growthChart');
            if (growthCtx) {
                new Chart(growthCtx, {
                    type: 'line',
                    data: {
                        labels: @json($growthLabels),
                        datasets: [
                            {
                                label: 'User Baru',
                                data: @json($userGrowthData),
                                borderColor: '#fb7185',
                                backgroundColor: 'rgba(251, 113, 133, 0.2)',
                                tension: 0.35,
                                fill: true,
                            },
                            {
                                label: 'Resep Baru',
                                data: @json($recipeGrowthData),
                                borderColor: '#38bdf8',
                                backgroundColor: 'rgba(56, 189, 248, 0.2)',
                                tension: 0.35,
                                fill: true,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                            },
                        },
                    },
                });
            }

            const geoCtx = document.getElementById('userGeoMap');
            if (geoCtx) {
                const countryData = @json($userCountries->pluck('total', 'code'));
                const geoLabels = Object.keys(countryData);
                const geoValues = Object.values(countryData);

                new Chart(geoCtx, {
                    type: 'bar',
                    data: {
                        labels: geoLabels,
                        datasets: [{
                            label: 'Pengguna',
                            data: geoValues,
                            backgroundColor: '#f97316',
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                            },
                        },
                        plugins: {
                            legend: { display: false },
                        },
                    },
                });
            }
        </script>
    @endpush
</x-app-layout>
