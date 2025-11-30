<section class="space-y-6">
    <header class="space-y-2">
        <h2 class="text-2xl font-heading text-plum-700 dark:text-ivory">Hapus Akun</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300">
            Menghapus akun akan menghilangkan seluruh data dan koleksi secara permanen. Pastikan Anda telah mencadangkan informasi penting.
        </p>
    </header>

    <button
        type="button"
        class="inline-flex items-center gap-2 rounded-full px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-plum-500 shadow-glow hover:opacity-90 transition"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4" />
        </svg>
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="space-y-6 p-6">
            @csrf
            @method('delete')

            <div class="space-y-3">
                <h2 class="text-xl font-heading text-plum-700 dark:text-ivory">Apakah kamu yakin?</h2>
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    Setelah akun dihapus, semua resep, koleksi, dan data komunitasmu akan hilang permanen. Masukkan password untuk konfirmasi.
                </p>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-600 dark:text-slate-200 mb-2">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full rounded-xl bg-white/80 dark:bg-plum-900/40 border border-rose-100 focus:border-rose-200 focus:ring-2 focus:ring-rose-300 text-slate-700 dark:text-ivory"
                    placeholder="Masukkan password"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" class="btn-secondary" x-on:click="$dispatch('close')">
                    Batalkan
                </button>
                <button type="submit" class="btn-primary bg-gradient-to-r from-rose-500 to-plum-500">
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
