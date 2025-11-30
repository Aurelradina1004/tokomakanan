<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 dark:text-slate-100">System Logs</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Audit trail aksi admin dan error penting.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-500 hover:bg-rose-50 transition">← Kembali ke dashboard</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
                <form method="GET" class="grid gap-4 lg:grid-cols-[2fr,1fr,1fr,auto] items-end">
                    <div>
                        <label for="search" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Cari</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] }}" class="mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900" placeholder="Aksi atau deskripsi">
                    </div>
                    <div>
                        <label for="level" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Level</label>
                        <select id="level" name="level" class="mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                            <option value="">Semua</option>
                            @foreach ($availableLevels as $level)
                                <option value="{{ $level }}" @selected($filters['level'] === $level)>{{ ucfirst($level) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="action" class="text-xs font-semibold text-slate-500 dark:text-slate-400">Aksi</label>
                        <select id="action" name="action" class="mt-1 w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                            <option value="">Semua</option>
                            @foreach ($availableActions as $action)
                                <option value="{{ $action }}" @selected($filters['action'] === $action)>{{ $action }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-rose-500 text-white px-4 py-2 text-sm font-semibold shadow hover:bg-rose-600 transition">Terapkan</button>
                        <a href="{{ route('admin.logs.index') }}" class="inline-flex items-center gap-2 rounded-full border border-rose-200 px-4 py-2 text-sm text-rose-500 hover:bg-rose-50 transition">Reset</a>
                    </div>
                </form>
            </div>

            <div class="bg-white dark:bg-slate-900 border border-rose-100/60 dark:border-slate-800 rounded-3xl shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-rose-100/60 dark:divide-slate-800">
                    <thead class="bg-rose-50/80 dark:bg-slate-950/60">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Waktu</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Level</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Aksi</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Deskripsi</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Pelaku</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-300 uppercase">Subjek</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-50 dark:divide-slate-800">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-rose-50/60 dark:hover:bg-slate-800/60 transition">
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-300">{{ $log->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full
                                        {{ $log->level === 'error' ? 'bg-rose-100 text-rose-600' : ($log->level === 'warning' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600') }}">
                                        {{ strtoupper($log->level) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $log->action }}</td>
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-300">{{ $log->description ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-300">
                                    {{ $log->user?->name ?? 'System' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-300">
                                    @if ($log->subject_type)
                                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center text-slate-500 dark:text-slate-300">Belum ada log sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
