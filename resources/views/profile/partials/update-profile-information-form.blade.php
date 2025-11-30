<section class="space-y-6">
    <header class="space-y-2">
        <h2 class="text-2xl font-heading text-plum-700 dark:text-ivory">Informasi Profil</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300">
            Perbarui nama, email, serta informasi akun yang ingin ditampilkan kepada komunitas.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    @php
        use Illuminate\Support\Facades\Storage;

        $currentAvatarUrl = $user->avatar_path
            ? Storage::url($user->avatar_path)
            : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=FBCFE8&color=831843';
    @endphp

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('patch')

        <div
            x-data="{
                preview: '{{ addslashes($currentAvatarUrl) }}',
                updatePreview(event) {
                    const [file] = event.target.files;
                    if (file) {
                        this.preview = URL.createObjectURL(file);
                    }
                }
            }"
            class="space-y-4"
        >
            <label class="block text-sm font-semibold text-slate-600 dark:text-slate-200">Foto Profil</label>

            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-full overflow-hidden ring-2 ring-rose-200/70 dark:ring-plum-700/60 shadow-sm">
                    <img :src="preview" alt="Avatar" class="w-full h-full object-cover" loading="lazy" />
                </div>

                <div class="space-y-2 text-sm text-slate-500 dark:text-slate-300">
                    <label class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-rose-200/70 text-rose-500 hover:bg-rose-50 dark:border-plum-700 dark:text-rose-200 dark:hover:bg-plum-900/40 cursor-pointer transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V8a2 2 0 00-2-2h-3.172a2 2 0 01-1.414-.586l-1.828-1.828A2 2 0 0010.172 3H6a2 2 0 00-2 2v13a2 2 0 002 2z" />
                        </svg>
                        <span>Unggah foto baru</span>
                        <input type="file" name="avatar" accept="image/*" class="hidden" @change="updatePreview" />
                    </label>
                    <p>Maks 2MB, format JPG, PNG, atau WEBP. Foto akan otomatis dipangkas menjadi bulat.</p>
                    <x-input-error :messages="$errors->get('avatar')" />
                </div>
            </div>
        </div>

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-600 dark:text-slate-200 mb-2">Nama Lengkap</label>
            <input id="name" name="name" type="text" class="w-full rounded-xl bg-white border border-rose-100 focus:border-rose-200 focus:ring-2 focus:ring-rose-300 text-slate-700 dark:bg-plum-900/40 dark:text-ivory" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-600 dark:text-slate-200 mb-2">Email</label>
            <input id="email" name="email" type="email" class="w-full rounded-xl bg-white border border-rose-100 focus:border-rose-200 focus:ring-2 focus:ring-rose-300 text-slate-700 dark:bg-plum-900/40 dark:text-ivory" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="rounded-xl bg-rose-50/70 dark:bg-rose-900/20 border border-rose-100/60 dark:border-rose-500/30 px-4 py-3 mt-3 space-y-2 text-sm">
                    <p class="text-rose-600 dark:text-rose-200">Email kamu belum terverifikasi.</p>
                    <p class="text-slate-500 dark:text-slate-300">
                        <button form="send-verification" class="text-rose-500 hover:text-rose-600 font-semibold">
                            Klik untuk kirim ulang tautan verifikasi
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="font-semibold text-emerald-500 dark:text-mint">Tautan verifikasi baru telah dikirim ke email kamu.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-500 dark:text-slate-300"
                >Perubahan tersimpan.</p>
            @endif
        </div>
    </form>
</section>
