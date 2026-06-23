<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 space-y-6">

        {{-- HERO SECTION --}}
        <div class="rounded-[2rem] overflow-hidden bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-700 p-8 text-white shadow-[0_25px_50px_rgba(59,130,246,0.25)]">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-sky-200">
                        RIWAYAT KEHADIRAN
                    </p>

                    <h1 class="mt-3 text-4xl font-bold">
                        Riwayat Absensi
                    </h1>

                    <p class="mt-3 text-slate-200 max-w-2xl">
                        Lihat seluruh data kehadiran, keterlambatan,
                        izin, sakit, dan tidak hadir selama masa magang.
                    </p>
                </div>

                <div class="rounded-3xl bg-white/10 backdrop-blur-sm p-6 min-w-[220px]">
                    <p class="text-sm text-sky-200">
                        Total Data
                    </p>

                    <h2 class="mt-2 text-5xl font-bold">
                        {{ $data->total() }}
                    </h2>

                    <p class="mt-2 text-sm text-slate-200">
                        Riwayat Absensi
                    </p>
                </div>

            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- HADIR --}}
            <div class="bg-white rounded-3xl border border-emerald-100 shadow-lg p-6">
                <p class="text-sm text-emerald-600 font-medium">
                    Total Hadir
                </p>

                <h3 class="mt-3 text-4xl font-bold text-emerald-700">
                    {{ $totalHadir }}
                </h3>

                <p class="mt-2 text-xs text-slate-500">
                    Kehadiran berhasil tercatat
                </p>
            </div>

            {{-- TERLAMBAT --}}
            <div class="bg-white rounded-3xl border border-amber-100 shadow-lg p-6">
                <p class="text-sm text-amber-600 font-medium">
                    Total Terlambat
                </p>

                <h3 class="mt-3 text-4xl font-bold text-amber-700">
                    {{ $totalTerlambat }}
                </h3>

                <p class="mt-2 text-xs text-slate-500">
                    Kehadiran melewati batas waktu
                </p>
            </div>

            {{-- IZIN --}}
            <div class="bg-white rounded-3xl border border-blue-100 shadow-lg p-6">
                <p class="text-sm text-blue-600 font-medium">
                    Total Izin
                </p>

                <h3 class="mt-3 text-4xl font-bold text-blue-700">
                    {{ $totalIzin }}
                </h3>

                <p class="mt-2 text-xs text-slate-500">
                    Pengajuan izin diterima
                </p>
            </div>

            {{-- TIDAK HADIR --}}
            <div class="bg-white rounded-3xl border border-red-100 shadow-lg p-6">
                <p class="text-sm text-red-600 font-medium">
                    Total Tidak Hadir
                </p>

                <h3 class="mt-3 text-4xl font-bold text-red-700">
                    {{ $totalTidakHadir }}
                </h3>

                <p class="mt-2 text-xs text-slate-500">
                    Tidak melakukan absensi
                </p>
            </div>

        </div>

        {{-- FILTER --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-6">

            <div class="mb-6">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-400">
                    FILTER DATA
                </p>

                <h3 class="mt-2 text-xl font-bold text-slate-900">
                    Cari Riwayat Absensi
                </h3>
            </div>

            <form method="GET"
                  id="filterForm"
                  class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Tanggal Awal
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        value="{{ request('start_date') }}"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Tanggal Akhir
                    </label>

                    <input
                        type="date"
                        name="end_date"
                        value="{{ request('end_date') }}"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-500">

                        <option value="">Semua Status</option>

                        <option value="hadir" {{ request('status')=='hadir' ? 'selected' : '' }}>
                            Hadir
                        </option>

                        <option value="terlambat" {{ request('status')=='terlambat' ? 'selected' : '' }}>
                            Terlambat
                        </option>

                        <option value="izin" {{ request('status')=='izin' ? 'selected' : '' }}>
                            Izin
                        </option>

                        <option value="sakit" {{ request('status')=='sakit' ? 'selected' : '' }}>
                            Sakit
                        </option>

                        <option value="tidak_hadir" {{ request('status')=='tidak_hadir' ? 'selected' : '' }}>
                            Tidak Hadir
                        </option>

                    </select>
                </div>

                <div class="xl:col-span-2 flex items-end gap-3">

                    <button
                        type="submit"
                        class="w-full xl:w-auto inline-flex justify-center items-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">

                        Terapkan
                    </button>

                    <a href="{{ route('history.attendance.index') }}"
                       class="w-full xl:w-auto inline-flex justify-center items-center rounded-2xl border border-slate-200 bg-slate-50 px-6 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">

                        Reset
                    </a>

                </div>

            </form>

        </div>

        {{-- TABLE CARD --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-lg font-bold text-slate-900">
                    Data Riwayat Absensi
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Seluruh riwayat kehadiran peserta magang
                </p>
            </div>

            {{-- TEMPEL TABLE LAMA KAMU DI SINI --}}

            {{-- Table Card --}}
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3 text-left font-medium">No</th>
                                <th class="px-6 py-3 text-left font-medium">Tanggal</th>
                                <th class="px-6 py-3 text-left font-medium">Jam Masuk</th>
                                <th class="px-6 py-3 text-left font-medium">Jam Pulang</th>
                                <th class="px-6 py-3 text-left font-medium">Status</th>
                                <th class="px-6 py-3 text-left font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100 text-sm text-gray-700">
                            @forelse($data as $index => $attendance)
                                <tr>
                                    <td class="px-6 py-4">{{ ($data->currentPage()-1) * $data->perPage() + $index + 1 }}</td>
                                    <td class="px-6 py-4">{{ $attendance->formatted_tanggal ?? $attendance->tanggal }}</td>
                                    <td class="px-6 py-4">{{ $attendance->formatted_jam_masuk }}</td>
                                    <td class="px-6 py-4">{{ $attendance->formatted_jam_pulang }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $s = $attendance->status;
                                            $badgeClass = match($s) {
                                                'hadir' => 'bg-emerald-100 text-emerald-700',
                                                'terlambat' => 'bg-amber-100 text-amber-700',
                                                'izin' => 'bg-blue-100 text-blue-700',
                                                'sakit' => 'bg-purple-100 text-purple-700',
                                                'tidak_hadir', 'alpha' => 'bg-rose-100 text-rose-700',
                                                default => 'bg-slate-100 text-slate-700',
                                            };
                                            $label = ($s == 'alpha' || $s == 'tidak_hadir') ? 'Tidak Hadir' : ($s ? ucfirst($s) : '-');
                                        @endphp
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass }}">{{ $label }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($attendance->source === 'attendance')
                                            <a href="{{ route('history.attendance.show', $attendance->id) }}" class="text-blue-600 font-semibold">Detail</a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">Belum ada data absensi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <form method="GET" class="flex items-center gap-3">
                                <input type="hidden" name="start_date" value="{{ request('start_date') }}" />
                                <input type="hidden" name="end_date" value="{{ request('end_date') }}" />
                                <input type="hidden" name="status" value="{{ request('status') }}" />
                                <label class="text-sm text-gray-600">Per Halaman:</label>
                                @php $selected = request()->query('per_page', '15'); @endphp
                                <select name="per_page" onchange="this.form.submit()" class="ml-2 block border rounded-xl px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="15" {{ $selected == '15' ? 'selected' : '' }}>15</option>
                                    <option value="25" {{ $selected == '25' ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ $selected == '50' ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ $selected == '100' ? 'selected' : '' }}>100</option>
                                    <option value="all" {{ strtolower($selected) == 'all' ? 'selected' : '' }}>All</option>
                                </select>
                            </form>
                        </div>
                        <div>
                            <div class="flex justify-end">
                                {{ $data->withQueryString()->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
