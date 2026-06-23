<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-6">
                {{-- HERO DASHBOARD --}}
                <div class="rounded-3xl bg-gradient-to-r from-sky-700 via-indigo-700 to-violet-700 p-8 text-white shadow-2xl overflow-hidden">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div class="space-y-4 max-w-2xl">
                            <p class="text-sm uppercase tracking-[0.2em] text-sky-200">Dashboard Admin V2</p>
                            <h1 class="text-4xl font-bold tracking-tight">Selamat Datang, Admin</h1>
                            <p class="max-w-xl text-slate-100 text-base sm:text-lg">
                                Pantau kehadiran peserta magang, Sistem Presensi, dan ringkasan laporan dengan cepat dan professional.
                            </p>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl bg-white/10 border border-white/15 p-5 shadow-lg">
                                <p class="text-sm text-slate-200">Tanggal Hari Ini</p>
                                <p class="mt-3 text-2xl font-semibold">{{ now()->translatedFormat('l, d F Y') }}</p>
                            </div>
                            <div class="rounded-3xl bg-white/10 border border-white/15 p-5 shadow-lg">
                                <p class="text-sm text-slate-200">Absensi Hari Ini</p>
                                <p class="mt-3 text-2xl font-semibold">{{ $attendanceToday }}</p>
                            </div>
                            <div class="rounded-3xl bg-white/10 border border-white/15 p-5 shadow-lg">
                                <p class="text-sm text-slate-200">Status Sistem</p>
                                <span class="mt-3 inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-semibold text-white">
                                    {{ ucfirst($setting?->attendance_status ?? 'Tidak Aktif') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STATISTIK UTAMA --}}
                <div class="grid gap-6 xl:grid-cols-4 lg:grid-cols-2">
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-[0.16em]">Total Peserta</p>
                        <p class="mt-5 text-4xl font-semibold text-slate-900">{{ $totalPeserta }}</p>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-[0.16em]">Hadir Bulan Ini</p>
                        <p class="mt-5 text-4xl font-semibold text-emerald-600">{{ $totalHadir }}</p>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-[0.16em]">Terlambat Bulan Ini</p>
                        <p class="mt-5 text-4xl font-semibold text-rose-600">{{ $totalTerlambat }}</p>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-[0.16em]">Izin Bulan Ini</p>
                        <p class="mt-5 text-4xl font-semibold text-sky-600">{{ $monthlyIzin ?? 0 }}</p>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-[0.16em]">Sakit Bulan Ini</p>
                        <p class="mt-5 text-4xl font-semibold text-amber-600">{{ $monthlySakit ?? 0 }}</p>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-[0.16em]">Tidak Hadir Bulan Ini</p>
                        <p class="mt-5 text-4xl font-semibold text-rose-800">{{ $monthlyTidakHadir ?? 0 }}</p>
                    </div>
                </div>

                {{-- HIGHLIGHT CARD --}}
                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Top Performer Bulan Ini</p>
                                <h2 class="mt-3 text-2xl font-semibold text-slate-900">{{ $topPerformer?->name ?? 'Belum Ada Data' }}</h2>
                            </div>
                            <div class="rounded-3xl bg-slate-100 px-4 py-3 text-slate-700">
                                <p class="text-xs uppercase tracking-[0.24em]">Hadir</p>
                                <p class="mt-2 text-3xl font-semibold text-emerald-600">{{ $topPerformer?->hadir_count ?? 0 }}</p>
                            </div>
                        </div>
                        <p class="mt-4 text-sm text-slate-500">Peserta dengan jumlah hadir terbanyak pada bulan berjalan.</p>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Paling Sering Terlambat Bulan Ini</p>
                                <h2 class="mt-3 text-2xl font-semibold text-slate-900">{{ $mostLate?->name ?? 'Belum Ada Data' }}</h2>
                            </div>
                            <div class="rounded-3xl bg-slate-100 px-4 py-3 text-slate-700">
                                <p class="text-xs uppercase tracking-[0.24em]">Terlambat</p>
                                <p class="mt-2 text-3xl font-semibold text-rose-600">{{ $mostLate?->terlambat_count ?? 0 }}</p>
                            </div>
                        </div>
                        <p class="mt-4 text-sm text-slate-500">Peserta dengan frekuensi terlambat tertinggi pada bulan berjalan.</p>
                    </div>
                </div>

                {{-- GRAFIK & AKTIVITAS TERBARU --}}
                <div class="grid gap-6 lg:grid-cols-2 xl:grid-cols-3 items-start">
                    <div class="xl:col-span-2 rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200 h-full">
                        <div class="flex items-start justify-between gap-4">
                                <div class="items-start">
                                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Statistik Kehadiran</p>
                                <h2 class="mt-2 text-2xl font-semibold text-slate-900">Statistik Kehadiran Bulan Ini</h2>
                            </div>
                            <div class="rounded-3xl bg-slate-50 px-4 py-2 text-sm text-slate-600">
                                Total Bulan Ini: {{ $monthlyTotal }}</div>
                        </div>
                            <div class="mt-8 h-80" style="height:320px;">
                                <canvas id="attendanceChart" class="w-full h-full" style="width:100% !important; height:100% !important; display:block;"></canvas>
                            </div>
                    </div>
                    <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200 h-full">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Aktivitas Terbaru</p>
                                <h2 class="mt-2 text-2xl font-semibold text-slate-900">5 Absensi Terakhir</h2>
                            </div>
                            <a href="{{ route('admin.attendance') }}" class="text-blue-600 font-semibold">Lihat Semua</a>
                        </div>
                        <div class="mt-6 space-y-4">
                            @foreach($recentAttendances as $attendance)
                                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900 truncate">{{ $attendance->user->name }}</p>
                                            <p class="text-sm text-slate-500">{{ $attendance->formatted_tanggal ?? $attendance->tanggal }} · {{ $attendance->formatted_jam_masuk ?? ($attendance->jam_masuk ?? '--:--') }}</p>
                                        </div>
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $attendance->status == 'hadir' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                            {{ $attendance->status == 'hadir' ? 'Hadir' : 'Terlambat' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- RINGKASAN SISTEM --}}
                <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Ringkasan Sistem</p>
                            <h2 class="mt-2 text-2xl font-semibold text-slate-900">Pengaturan Presensi</h2>
                        </div>
                        <p class="max-w-2xl text-sm text-slate-500">Semua nilai diambil langsung dari pengaturan Sistem Presensi.</p>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="rounded-3xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Hari Kerja</p>
                            <p class="mt-3 text-lg font-semibold text-slate-900">{{ $setting?->work_days ?? 'Senin-Sabtu' }}</p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Jam Masuk</p>
                            <p class="mt-3 text-lg font-semibold text-slate-900">{{ $checkInTime ?? ($setting?->check_in_time ?? '--:--') }}</p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Batas Terlambat</p>
                            <p class="mt-3 text-lg font-semibold text-slate-900">{{ $lateLimitTime ?? ($setting?->late_limit ?? '--:--') }}</p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Jam Pulang</p>
                            <p class="mt-3 text-lg font-semibold text-slate-900">{{ $checkOutTime ?? ($setting?->check_out_time ?? '--:--') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartEl = document.getElementById('attendanceChart');
        if (chartEl) {
            const ctx = chartEl.getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Tidak Hadir'],
                    datasets: [{
                        label: 'Jumlah',
                        data: @json($chartData),
                        backgroundColor: ['#22c55e', '#ef4444', '#0ea5e9', '#f59e0b', '#a21caf'],
                        borderRadius: 12,
                        barThickness: 40
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: true }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#475569', font: { weight: 600 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#e2e8f0' },
                            ticks: { color: '#475569' }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>
