<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 dark:text-slate-100">Konfigurasi Platform</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Atur role pengguna dan konten unggulan beranda.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-500 hover:bg-rose-50 transition">← Kembali ke dashboard</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 dark:bg-emerald-900/40 dark:border-emerald-700 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-2">
                <section class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Kelola Role Pengguna</h3>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">Promosi/demosi role member dan admin secara cepat.</p>

                    <form method="POST" action="{{ route('admin.configuration.roles') }}" class="mt-4 space-y-6">
                        @csrf
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-200">Promosikan ke Admin</h4>
                                <select name="make_admin[]" multiple size="8" class="mt-2 w-full rounded-xl border border-rose-100 dark:border-slate-800 dark:bg-slate-900 text-sm">
                                    @forelse ($members as $member)
                                        <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                                    @empty
                                        <option disabled>Tidak ada member tersedia</option>
                                    @endforelse
                                </select>
                                <p class="mt-2 text-xs text-slate-400">Gunakan Cmd/Ctrl untuk memilih banyak member.</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-200">Turunkan ke Member</h4>
                                <select name="make_member[]" multiple size="8" class="mt-2 w-full rounded-xl border border-rose-100 dark:border-slate-800 dark:bg-slate-900 text-sm">
                                    @forelse ($admins as $admin)
                                        <option value="{{ $admin->id }}">{{ $admin->name }} ({{ $admin->email }})</option>
                                    @empty
                                        <option disabled>Tidak ada admin lain</option>
                                    @endforelse
                                </select>
                                <p class="mt-2 text-xs text-slate-400">Admin utama tetap memiliki akses penuh.</p>
                            </div>
                        </div>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-rose-500 text-white px-4 py-2 text-sm font-semibold shadow hover:bg-rose-600 transition">Simpan Perubahan Role</button>
                    </form>
                </section>

                <section class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Konten Unggulan Beranda</h3>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">Pilih resep dan galeri untuk ditonjolkan di landing page.</p>

                    <form method="POST" action="{{ route('admin.configuration.featured') }}" class="mt-4 space-y-6">
                        @csrf
                        <div class="grid gap-4 lg:grid-cols-2">
                            <div>
                                <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-200">Resep Unggulan</h4>
                                <select name="featured_recipe_ids[]" multiple size="8" class="mt-2 w-full rounded-xl border border-rose-100 dark:border-slate-800 dark:bg-slate-900 text-sm">
                                    @foreach ($candidateRecipes as $recipe)
                                        <option value="{{ $recipe->id }}" @selected(in_array($recipe->id, $settings['featured_recipe_ids'] ?? []))>{{ $recipe->title }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-2 text-xs text-slate-400">Resep terpilih akan muncul di section hero beranda.</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-200">Galeri Unggulan</h4>
                                <select name="featured_gallery_ids[]" multiple size="8" class="mt-2 w-full rounded-xl border border-rose-100 dark:border-slate-800 dark:bg-slate-900 text-sm">
                                    @foreach ($featuredGalleries as $gallery)
                                        <option value="{{ $gallery->id }}" selected>{{ $gallery->title }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-2 text-xs text-slate-400">Galeri dapat ditambahkan via panel moderasi.</p>
                            </div>
                        </div>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-rose-500 text-white px-4 py-2 text-sm font-semibold shadow hover:bg-rose-600 transition">Perbarui Konten Unggulan</button>
                    </form>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
