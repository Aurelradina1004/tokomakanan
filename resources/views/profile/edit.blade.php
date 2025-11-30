<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-2">
                <span class="badge-soft">Profil Saya</span>
                <h2 class="text-3xl font-heading text-plum-700 dark:text-ivory">Pengaturan Akun & Privasi</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Perbarui informasi pribadi, keamanan akun, dan preferensi lainnya di satu tempat.</p>
            </div>
        </div>
    </x-slot>

    <div class="bg-ivory dark:bg-midnight py-12">
        <div class="max-w-5xl mx-auto space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="card-soft p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card-soft p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="card-soft p-8 border border-rose-100/60 dark:border-plum-800/60">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
