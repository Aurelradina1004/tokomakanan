@php use Illuminate\Support\Str; @endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 dark:text-slate-100">Manajemen Pengguna</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Pantau anggota komunitas, kelola peran, dan ambil tindakan cepat bila diperlukan.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-500 hover:bg-rose-50 transition">← Kembali ke dashboard</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 dark:bg-emerald-900/40 dark:border-emerald-700 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-2xl border border-rose-200 bg-rose-50 dark:bg-rose-900/40 dark:border-rose-700 px-4 py-3 text-sm text-rose-700 dark:text-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Total Pengguna</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="rounded-2xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Admin Aktif</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['admins']) }}</p>
                </div>
                <div class="rounded-2xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Pengguna Diblokir</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['banned']) }}</p>
                </div>
                <div class="rounded-2xl border border-rose-100/70 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Pengguna Baru (7 hari)</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['newThisWeek']) }}</p>
                </div>
            </div>

            <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                <form method="GET" class="grid gap-4 md:grid-cols-[2fr,1fr,1fr,auto] items-end">
                    <div>
                        <label for="search" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Cari</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] }}" class="mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900" placeholder="Nama, email, username...">
                    </div>
                    <div>
                        <label for="role" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Peran</label>
                        <select id="role" name="role" class="mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                            <option value="">Semua</option>
                            <option value="admin" @selected($filters['role'] === 'admin')>Admin</option>
                            <option value="member" @selected($filters['role'] === 'member')>Member</option>
                        </select>
                    </div>
                    <div>
                        <label for="status" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Status</label>
                        <select id="status" name="status" class="mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                            <option value="">Semua</option>
                            <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                            <option value="banned" @selected($filters['status'] === 'banned')>Diblokir</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-rose-500 text-white px-4 py-2 text-sm font-semibold shadow hover:bg-rose-600 transition">Terapkan</button>
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-sm text-rose-500 hover:bg-rose-50 transition">Reset</a>
                    </div>
                </form>
            </div>

            <div class="bg-white dark:bg-slate-900 border border-rose-100/60 dark:border-slate-800 rounded-3xl shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-rose-100/60 dark:divide-slate-800">
                    <thead class="bg-rose-50/80 dark:bg-slate-950/60">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Pengguna</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Peran</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Aktivitas</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-50 dark:divide-slate-800">
                        @forelse ($users as $user)
                            <tr class="hover:bg-rose-50/60 dark:hover:bg-slate-800/60 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center text-rose-500 font-semibold">
                                            {{ strtoupper(Str::substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-800 dark:text-white">{{ $user->name }}</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-300">{{ $user->email }}</div>
                                            <div class="text-xs text-slate-400 mt-1">{{ $user->recipes_count }} resep • {{ $user->reviews_count }} review • {{ $user->galleries_count }} galeri</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-300 capitalize">{{ $user->role }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 dark:text-slate-300">
                                    <div>Gabung: {{ optional($user->created_at)->diffForHumans() }}</div>
                                    <div>Login terakhir: {{ optional($user->last_login_at)->diffForHumans() ?? '—' }}</div>
                                    <div>Total login: {{ number_format($user->login_count ?? 0) }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end flex-wrap gap-2 text-xs">
                                        <a href="{{ route('admin.users.show', $user) }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-3 py-1 font-semibold text-rose-500 hover:bg-rose-50 transition">Detail</a>

                                        @if ($user->isBanned())
                                            <form action="{{ route('admin.users.unban', $user) }}" method="POST" onsubmit="return confirm('Aktifkan kembali akun ini?');">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-emerald-200 px-3 py-1 font-semibold text-emerald-600 hover:bg-emerald-50 transition">Aktifkan</button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.users.ban', $user) }}" method="POST" onsubmit="return handleBan(this);">
                                                @csrf
                                                <input type="hidden" name="reason" value="">
                                                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-rose-300 px-3 py-1 font-semibold text-rose-600 hover:bg-rose-50 transition">Blokir</button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.users.reset-password', $user) }}" method="POST" onsubmit="return confirm('Kirim link reset password ke {{ $user->email }}?');">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-3 py-1 font-semibold text-slate-500 hover:bg-slate-100 transition">Reset Password</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center text-slate-500 dark:text-slate-300">Tidak ada pengguna yang sesuai dengan filter saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function handleBan(form) {
                const reason = prompt('Alasan pemblokiran (opsional):');
                if (reason === null) {
                    return false;
                }
                form.querySelector('input[name="reason"]').value = reason;
                return confirm('Yakin ingin memblokir akun ini?');
            }
        </script>
    @endpush
</x-app-layout>
