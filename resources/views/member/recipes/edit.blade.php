<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-3xl text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-500">Edit Resep</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Perbarui detail resep agar tetap menarik.</p>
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
            <!-- Success Message -->
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 dark:bg-emerald-900/40 dark:border-emerald-700 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-200 flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.293 7.293a1 1 0 00-1.414 1.414L10 12.414l2.293-2.293a1 1 0 001.414 1.414L11.414 10l-2.293 2.293a1 1 0 001.414 1.414L10 12.414l-2.293-2.293a1 1 0 00-1.414 1.414z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Recipe Preview Card -->
            <div class="mb-8 bg-white/70 dark:bg-slate-800/70 backdrop-blur-sm rounded-2xl border border-pink-100/60 dark:border-pink-800/60 p-6">
                <div class="flex items-start gap-4">
                    <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0">
                        @if ($recipe->cover_image_path)
                            <img src="{{ Storage::url($recipe->cover_image_path) }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-pink-200 to-purple-200 flex items-center justify-center">
                                <span class="text-3xl">🍰</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-white truncate">{{ $recipe->title }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-300 mt-1">{{ $recipe->summary }}</p>
                        <div class="flex items-center gap-4 mt-2">
                            <div class="flex items-center gap-1">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-pink-100 text-pink-600 dark:bg-pink-900/30 dark:text-pink-300">
                                    {{ ucfirst($recipe->difficulty) }}
                                </span>
                                <span class="text-xs text-slate-500 dark:text-slate-300">•</span>
                                <span class="text-xs text-slate-500 dark:text-slate-300">{{ $recipe->total_time_minutes ?? '—' }} menit</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <span class="text-xs text-slate-500 dark:text-slate-300">Diperbarui {{ $recipe->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('member.recipes.update', $recipe) }}" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                @include('member.recipes._form')

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row sm:justify-between gap-4">
                    <button
                        type="submit"
                        form="delete-recipe-form"
                        class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-5 py-3 text-sm font-semibold text-slate-400 hover:text-rose-500 hover:border-rose-300 transition-all duration-200"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus resep ini? Tindakan ini tidak dapat dibatalkan.');"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0118 0l-.867-12.142z" />
                        </svg>
                        Hapus Resep
                    </button>

                    <div class="flex gap-3">
                        <a href="{{ route('recipes.show', $recipe) }}" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-pink-200 px-5 py-3 text-sm font-semibold text-pink-500 hover:bg-pink-50 dark:hover:bg-pink-900/20 transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Lihat
                        </a>
                        <a href="{{ route('member.recipes.index') }}" class="inline-flex items-center gap-2 rounded-full border border-pink-200 px-5 py-3 text-sm font-semibold text-slate-400 hover:text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800/20 transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-3 font-semibold shadow-lg shadow-pink-200/50 hover:from-pink-600 hover:to-purple-600 hover:shadow-xl hover:shadow-pink-300/70 transition-all duration-300 transform hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m6 4l3 3" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>

            <form id="delete-recipe-form" action="{{ route('member.recipes.destroy', $recipe) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal (Hidden by default) -->
    <div x-data="{ showDeleteModal: false }" x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showDeleteModal = false">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="relative bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-xl transform transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <div class="bg-gradient-to-r from-rose-500 to-pink-500 px-4 py-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.607.796 3.016 2.48 4.144-1.394 2.24 2.832 3.032 4.144 1.394-2.24 2.832-3.032 4.144-1.394 2.24-3.032 4.144z" />
                            </svg>
                        </div>
                        <div class="ml-3 text-left">
                            <h3 class="text-lg leading-6 font-medium text-white">Hapus Resep?</h3>
                            <p class="mt-1 text-sm text-rose-100">Tindakan ini akan menghapus resep secara permanen dan tidak dapat dibatalkan.</p>
                        </div>
                        <div class="ml-auto pl-3">
                            <button type="button" @click="showDeleteModal = false" class="inline-flex text-white bg-white/20 hover:bg-white/30 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-rose-500 focus:ring-rose-500 rounded-md p-1">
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
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-gradient-to-br from-rose-400 to-pink-400 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0118 0l-.867-12.142z" />
                            </svg>
                        </div>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Apakah Anda yakin ingin menghapus resep ini?</p>
                        <div class="mt-4 flex justify-center gap-3">
                            <button @click="showDeleteModal = false" class="inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:w-auto sm:text-sm">
                                Batal
                            </button>
                            <button onclick="document.getElementById('delete-form').submit();" class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-rose-600 text-base font-medium text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 sm:w-auto sm:text-sm">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>