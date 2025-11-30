@extends('layouts.site')

@section('content')
    <section class="relative py-20 overflow-hidden bg-gradient-to-br from-pink-50 via-rose-50 to-white dark:from-pink-950 dark:via-rose-950 dark:to-slate-900">
        <div class="absolute inset-0 opacity-40 pointer-events-none">
            <div class="absolute top-0 left-0 w-96 h-96 bg-pink-200/30 rounded-full filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-[420px] h-[420px] bg-purple-200/30 rounded-full filter blur-3xl animate-pulse" style="animation-delay: 1.2s;"></div>
        </div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center space-y-4">
                <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-pink-100 text-pink-600 text-sm font-semibold dark:bg-pink-900/40 dark:text-pink-200">Tentang Kami</span>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-purple-500 to-rose-500">Dapur Manis</h1>
                <p class="max-w-2xl mx-auto text-lg text-slate-600 dark:text-slate-300">
                    Kami adalah komunitas pecinta dessert yang percaya bahwa setiap hidangan manis punya cerita. Di sini, para pembuat dessert, food stylist, dan penikmat manis berbagi inspirasi, tips, dan dukungan satu sama lain.
                </p>
            </div>

            <div class="grid gap-8 md:grid-cols-2">
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 shadow-xl p-8 space-y-4">
                    <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Visi Kami</h2>
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                        Menjadi ruang digital nomor satu bagi pecinta dessert di Indonesia untuk belajar, berbagi, dan berkembang bersama. Kami ingin mengangkat kreativitas lokal serta mempertemukan ide-ide manis dari berbagai penjuru nusantara.
                    </p>
                </div>
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 shadow-xl p-8 space-y-4">
                    <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Misi Kami</h2>
                    <ul class="space-y-2 text-slate-600 dark:text-slate-300">
                        <li class="flex gap-2">
                            <span class="text-pink-500">•</span>
                            <span>Menyediakan platform pembelajaran dan kolaborasi bagi kreator dessert.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="text-pink-500">•</span>
                            <span>Menginspirasi publik dengan resep autentik dan presentasi visual yang menawan.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="text-pink-500">•</span>
                            <span>Mendorong pertumbuhan UMKM dessert melalui paparan komunitas.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 shadow-xl p-8 space-y-6">
                <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Apa yang Kami Tawarkan</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="p-5 rounded-2xl bg-pink-50/70 dark:bg-pink-900/20 border border-pink-100/60 dark:border-pink-800/40 space-y-2">
                        <h3 class="text-lg font-semibold text-pink-600 dark:text-pink-300">Library Resep Premium</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300">Kurasi resep dessert terbaik yang mudah diikuti, dilengkapi foto dan tips plating.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-purple-50/70 dark:bg-purple-900/20 border border-purple-100/60 dark:border-purple-800/40 space-y-2">
                        <h3 class="text-lg font-semibold text-purple-600 dark:text-purple-300">Event & Kolaborasi</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300">Kegiatan kolaboratif seperti challenge dessert, kelas virtual, dan meet-up komunitas.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-rose-50/70 dark:bg-rose-900/20 border border-rose-100/60 dark:border-rose-800/40 space-y-2">
                        <h3 class="text-lg font-semibold text-rose-600 dark:text-rose-300">Highlight Kreator</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300">Sorotan mingguan untuk kreator yang aktif berbagi, lengkap dengan tips profesional.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-amber-50/70 dark:bg-amber-900/20 border border-amber-100/60 dark:border-amber-800/40 space-y-2">
                        <h3 class="text-lg font-semibold text-amber-600 dark:text-amber-300">Support UMKM Dessert</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300">Program dedikasi untuk membantu UMKM dessert menemukan audiens baru.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-pink-100/60 dark:border-pink-800 shadow-xl p-8 flex flex-col sm:flex-row items-center gap-6">
                <div class="flex-1 space-y-3">
                    <h2 class="text-2xl font-semibold text-slate-800 dark:text-white">Mari Berkenalan Lebih Dekat</h2>
                    <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">
                        Kami selalu terbuka untuk kolaborasi, saran, dan cerita manis dari Anda. Jangan ragu menghubungi tim Dapur Manis untuk info program komunitas atau partnership.
                    </p>
                    <div class="flex flex-wrap gap-3 text-sm">
                        <a href="mailto:halo@dapurmanis.id" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold shadow-lg hover:from-pink-600 hover:to-purple-600 transition">
                            📧 Email Kami
                        </a>
                        <a href="https://instagram.com/dapurmanis" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-pink-200 text-pink-500 font-semibold hover:bg-pink-50 dark:border-pink-700 dark:text-pink-300 dark:hover:bg-pink-900/20 transition">
                            📸 Instagram
                        </a>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    <div class="w-40 h-40 rounded-full bg-gradient-to-br from-pink-300 via-rose-300 to-purple-300 flex items-center justify-center text-white text-3xl shadow-xl">
                        🍮
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
