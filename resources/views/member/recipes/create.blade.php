<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-3xl text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-500">Buat Resep Baru</h2>
                <p class="text-sm text-slate-600 dark:text-slate-300">Bagikan kreasi dessert terbaikmu ke komunitas.</p>
            </div>
            <a href="{{ route('member.recipes.index') }}" class="inline-flex items-center gap-2 rounded-full border border-pink-200 px-4 py-2 text-sm font-semibold text-pink-500 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="bg-gradient-to-br from-pink-50 via-purple-50 to-rose-50 dark:from-pink-950 dark:via-purple-950 dark:to-rose-950 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Progress Indicator -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Progress</span>
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Lengkapi semua field untuk resep sempurna</span>
                </div>
                <div class="w-full bg-pink-200 dark:bg-pink-800 rounded-full h-2">
                    <div class="bg-gradient-to-r from-pink-500 to-purple-500 h-2 rounded-full" style="width: 75%"></div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="mb-8 p-4 bg-white/70 dark:bg-slate-800/70 backdrop-blur-sm rounded-2xl border border-pink-100/60 dark:border-pink-800/60">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 flex items-center justify-center text-white flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v.01M12 12h.01M16 20a4 4 0 01-4-4 4 4 0 00-4 4z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-white">Tips Membuat Resep yang Menarik</h3>
                        <ul class="mt-1 text-xs text-slate-600 dark:text-slate-300 space-y-1">
                            <li>• Gunakan foto berkualitas tinggi dengan pencahayaan yang baik</li>
                            <li>• Tulis langkah yang jelas dan mudah diikuti</li>
                            <li>• Sertakan informasi nutrisi untuk pembaca yang sadar kesehatan</li>
                        </ul>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('member.recipes.store') }}" enctype="multipart/form-data" class="space-y-8">
                @csrf

                @include('member.recipes._form')

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row sm:justify-end gap-4 mt-8">
                    <button type="button" onclick="window.history.back()" class="inline-flex items-center justify-center gap-2 rounded-full border border-pink-200 px-6 py-3 text-sm font-semibold text-pink-500 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white px-8 py-3 font-semibold shadow-lg shadow-pink-200/50 hover:from-pink-600 hover:to-purple-600 hover:shadow-xl hover:shadow-pink-300/70 transition-all duration-300 transform hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m6 4l3 3" />
                        </svg>
                        Simpan Resep
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Success Modal (Hidden by default) -->
    <div x-data="{ showModal: false }" x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showModal = false">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="relative bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-xl transform transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <div class="bg-gradient-to-r from-pink-500 to-purple-500 px-4 py-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-3 text-left">
                            <h3 class="text-lg leading-6 font-medium text-white">Resep Berhasil Disimpan!</h3>
                            <p class="mt-1 text-sm text-pink-100">Resep Anda telah berhasil disimpan dan akan segera ditinjau oleh tim kami.</p>
                        </div>
                        <div class="ml-auto pl-3">
                            <button type="button" @click="showModal = false" class="inline-flex text-white bg-white/20 hover:bg-white/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-pink-500 focus:ring-pink-500 rounded-md p-1">
                                <span class="sr-only">Tutup</span>
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l-4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-5 bg-white dark:bg-slate-800 sm:p-6 sm:pb-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-gradient-to-br from-pink-400 to-purple-400 mb-4">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white mt-2">Terima Kasih!</h3>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Resep Anda sedang dalam proses tinjau. Anda akan menerima notifikasi setelah resep disetujui.</p>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-slate-900 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="showModal = false" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-gradient-to-r from-pink-500 to-purple-500 text-base font-medium text-white hover:from-pink-600 hover:to-purple-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-pink-500 focus:ring-pink-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Kembali ke Dashboard
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>