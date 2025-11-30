<section class="space-y-6">
    <header class="space-y-2">
        <h2 class="text-2xl font-heading text-plum-700 dark:text-ivory">Keamanan Akun</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300">
            Gunakan password unik dan kuat untuk menjaga akun tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-semibold text-slate-600 dark:text-slate-200 mb-2">Password Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" class="w-full rounded-xl bg-white/80 dark:bg-plum-900/40 border border-rose-100 focus:border-rose-200 focus:ring-2 focus:ring-rose-300 text-slate-700 dark:text-ivory" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-semibold text-slate-600 dark:text-slate-200 mb-2">Password Baru</label>
            <input id="update_password_password" name="password" type="password" class="w-full rounded-xl bg-white/80 dark:bg-plum-900/40 border border-rose-100 focus:border-rose-200 focus:ring-2 focus:ring-rose-300 text-slate-700 dark:text-ivory" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-semibold text-slate-600 dark:text-slate-200 mb-2">Konfirmasi Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full rounded-xl bg-white/80 dark:bg-plum-900/40 border border-rose-100 focus:border-rose-200 focus:ring-2 focus:ring-rose-300 text-slate-700 dark:text-ivory" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Simpan Password Baru</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-500 dark:text-slate-300"
                >Password berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
