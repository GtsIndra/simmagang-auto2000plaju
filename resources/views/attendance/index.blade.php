<x-app-layout>
    <div class="relative min-h-screen overflow-hidden bg-[#f8fafc] py-6">
        <div class="absolute left-[-120px] top-[-80px] h-80 w-80 rounded-full bg-sky-300/20 blur-3xl"></div>
        <div class="absolute right-[-120px] top-[-100px] h-80 w-80 rounded-full bg-violet-400/20 blur-3xl"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @php
                $buttonLabel = 'Mulai Absensi';
                if ($todayStatus === 'Sudah Check In') {
                    $buttonLabel = 'Absen Pulang';
                } elseif ($todayStatus === 'Sudah Check Out') {
                    $buttonLabel = '';
                }

                $statusIcon = '🟠';
                $statusCardClass = 'bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 text-white shadow-lg';
                $statusBadgeColor = 'bg-orange-500/20 text-orange-50';
                $statusBadgeText = 'Belum Absen';
                if ($todayStatus === 'Sudah Check In') {
                    $statusIcon = '🟢';
                    $statusCardClass = 'bg-gradient-to-r from-emerald-500 via-emerald-600 to-lime-500 text-white shadow-lg';
                    $statusBadgeColor = 'bg-emerald-500/20 text-emerald-50';
                    $statusBadgeText = 'Hadir';
                } elseif ($todayStatus === 'Sudah Check Out') {
                    $statusIcon = '🟢';
                    $statusCardClass = 'bg-gradient-to-r from-slate-800 via-slate-900 to-slate-700 text-white shadow-lg';
                    $statusBadgeColor = 'bg-emerald-500/20 text-emerald-50';
                    $statusBadgeText = 'Absensi Selesai';
                } elseif ($todayStatus === 'Terlambat') {
                    $statusIcon = '🔴';
                    $statusCardClass = 'bg-gradient-to-r from-red-500 via-rose-500 to-pink-500 text-white shadow-lg';
                    $statusBadgeColor = 'bg-red-500/20 text-red-50';
                    $statusBadgeText = 'Terlambat';
                }

                $buttonClass = 'bg-white/10 text-white hover:bg-white/20';

                $initials = '';
                foreach (explode(' ', trim($user->name)) as $word) {
                    $initials .= strtoupper(substr($word, 0, 1));
                    if (strlen($initials) >= 2) {
                        break;
                    }
                }
            @endphp

            <section class="rounded-[2rem] p-8 text-white shadow-[0_25px_50px_rgba(59,130,246,0.25)] overflow-hidden border border-white/15" style="background: linear-gradient(135deg,#0ea5e9,#2563eb,#7c3aed,#9333ea); backdrop-filter: blur(20px);">
                <div class="grid gap-8 lg:grid-cols-[1.6fr_0.9fr] lg:items-center">
                    <div class="space-y-6">
                        <div class="flex items-center gap-5">
                            <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-white/15 text-3xl font-bold text-white ring-1 ring-white/20">{{ $initials }}</div>
                            <div>
                                <p class="text-sm uppercase tracking-[0.3em] text-sky-200">Dashboard Peserta</p>
                                <h1 class="mt-2 text-4xl font-semibold leading-tight sm:text-5xl">Hai, {{ $user->name }}</h1>
                                <p class="mt-3 text-base text-slate-200">Role <span class="font-semibold">{{ ucfirst($user->role) }}</span> • {{ now()->translatedFormat('l, d F Y') }}</p>
                            </div>
                        </div>
                        <div class="rounded-3xl {{ $statusCardClass }} ring-1 ring-white/20 backdrop-blur-xl transition duration-300 ease-in-out hover:-translate-y-1 p-6">
                            <p class="text-xs uppercase tracking-[0.32em] text-white/80">Status Hari Ini</p>
                            <div class="mt-4 flex flex-wrap items-center gap-4">
                                <span class="inline-flex h-16 w-16 items-center justify-center rounded-3xl bg-white/20 text-3xl text-white">{{ $statusIcon }}</span>
                                <div>
                                    <p class="text-3xl font-semibold text-white">{{ $todayStatus }}</p>
                                    <p class="mt-1 text-sm text-white/80">Ringkasan absensi dan jam kerja Anda hari ini.</p>
                                </div>
                            </div>
                            <div class="mt-4 inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $statusBadgeColor }}">{{ $statusBadgeText }}</div>
                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-3xl bg-white/20 p-4 text-white border border-white/20">
                                    <p class="text-xs uppercase tracking-[0.28em] text-white/75">Jam Masuk</p>
                                    <p class="mt-2 text-xl font-semibold text-white">{{ $todayAttendance?->jam_masuk ? substr($todayAttendance->jam_masuk, 0, 5) : '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-white/20 p-4 text-white border border-white/20">
                                    <p class="text-xs uppercase tracking-[0.28em] text-white/75">Jam Pulang</p>
                                    <p class="mt-2 text-xl font-semibold text-white">{{ $todayAttendance?->jam_pulang ? substr($todayAttendance->jam_pulang, 0, 5) : '-' }}</p>
                                </div>
                            </div>
                            @if($todayStatus === 'Sudah Check Out')
                                <div class="mt-6 inline-flex items-center rounded-full bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-700">✓ Absensi Hari Ini Selesai</div>
                            @else
                                <div class="mt-6">
                                    @if(empty($isHoliday))
                                        <a href="{{ route('attendance.form') }}" class="inline-flex w-full min-w-[70%] items-center justify-center rounded-full bg-gradient-to-r from-cyan-500 to-blue-600 px-6 py-4 text-sm font-semibold text-white shadow-[0_0_30px_rgba(6,182,212,0.35)] transition duration-300 ease-in-out hover:scale-105">{{ $buttonLabel }}</a>
                                    @else
                                        <div class="inline-flex w-full min-w-[70%] items-center justify-center rounded-full bg-slate-100 px-6 py-4 text-sm font-semibold text-slate-700">Hari Libur - Absensi tidak diperlukan</div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="rounded-[2rem] bg-white/10 border border-white/15 p-6 shadow-[0_25px_50px_rgba(59,130,246,0.12)] text-slate-100 backdrop-blur-xl transition duration-300 ease-in-out hover:-translate-y-1">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm uppercase tracking-[0.28em] text-slate-300">Pengumuman</p>
                                <h3 class="mt-3 text-xl font-semibold text-white">Info Hari Ini</h3>
                            </div>
                            <div class="inline-flex h-12 w-12 items-center justify-center rounded-3xl bg-white/10 text-white shadow-sm">
                                📣
                            </div>
                        </div>
                        <div class="mt-6 rounded-3xl bg-white/10 p-4 border border-white/10 text-slate-200">
                            @if(!empty($setting) && !empty($setting->announcement))
                                <p class="text-sm leading-relaxed">{{ $setting->announcement }}</p>
                            @else
                                <p class="text-sm leading-relaxed">Tidak ada pengumuman terbaru.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            @if(session('success') || session('error'))
                <div class="rounded-3xl border px-5 py-4 text-sm shadow-sm {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    {{ session('success') ?? session('error') }}
                </div>
            @endif

            <section class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-3xl bg-gradient-to-br from-sky-600 via-cyan-500 to-indigo-600 p-6 text-white shadow-[0_25px_50px_rgba(59,130,246,0.18)] transition duration-300 ease-in-out hover:-translate-y-1">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.24em] text-cyan-100/90">Total Absensi</p>
                            <p class="mt-4 text-5xl font-bold">{{ $totalAbsensi }}</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 p-4 text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-sky-100/80">Total absensi yang dicatat.</p>
                </div>
                <div class="rounded-3xl bg-gradient-to-br from-emerald-500 via-lime-500 to-emerald-600 p-6 text-white shadow-[0_25px_50px_rgba(16,185,129,0.18)] transition duration-300 ease-in-out hover:-translate-y-1">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.24em] text-emerald-100/90">Total Hadir</p>
                            <p class="mt-4 text-5xl font-bold">{{ $totalHadir }}</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 p-4 text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-emerald-100/80">Jumlah kehadiran valid.</p>
                </div>
                <div class="rounded-3xl bg-gradient-to-br from-red-500 via-rose-500 to-red-700 p-6 text-white shadow-[0_25px_50px_rgba(107,114,128,0.18)] transition duration-300 ease-in-out hover:-translate-y-1">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.24em] text-slate-100/90">Total Tidak Hadir</p>
                            <p class="mt-4 text-5xl font-bold">{{ $totalTidakHadir }}</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 p-4 text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 0l-3.536-3.536m3.536 3.536L12 10.364m0 0l-3.536 3.536M18.364 18.364l-3.536-3.536m0 0l-3.536 3.536m3.536-3.536L12 21m0 0l-3.536-3.536" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-slate-100/80">Jumlah ketidak hadiran.</p>
                </div>
                <div class="rounded-3xl bg-gradient-to-br from-orange-500 via-amber-500 to-orange-700 p-6 text-white shadow-[0_25px_50px_rgba(249,115,22,0.18)] transition duration-300 ease-in-out hover:-translate-y-1">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.24em] text-rose-100/90">Total Terlambat</p>
                            <p class="mt-4 text-5xl font-bold">{{ $totalTerlambat }}</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 p-4 text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-rose-100/80">Jumlah keterlambatan terdeteksi.</p>
                </div>
                <div class="rounded-3xl bg-gradient-to-br from-sky-500 via-cyan-500 to-sky-700 p-6 text-white shadow-[0_25px_50px_rgba(56,189,248,0.18)] transition duration-300 ease-in-out hover:-translate-y-1">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.24em] text-cyan-100/90">Total Izin</p>
                            <p class="mt-4 text-5xl font-bold">{{ $totalIzin }}</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 p-4 text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-9v18" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-sky-100/80">Jumlah pengajuan izin bulan ini.</p>
                </div>
                <div class="rounded-3xl bg-gradient-to-br from-rose-500 via-fuchsia-500 to-violet-700 p-6 text-white shadow-[0_25px_50px_rgba(236,72,153,0.18)] transition duration-300 ease-in-out hover:-translate-y-1">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.24em] text-rose-100/90">Total Sakit</p>
                            <p class="mt-4 text-5xl font-bold">{{ $totalSakit }}</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 p-4 text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8h.01M12 12h.01M12 16h.01M6.343 6.343a8 8 0 0111.314 0M6.343 17.657a8 8 0 0111.314 0" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-fuchsia-100/80">Jumlah pengajuan sakit bulan ini.</p>
                </div>
            </section>


            <section class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                <div class="flex items-center justify-between gap-4 pb-4 border-b border-slate-200">
                    <div>
                        <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Jadwal Kerja</p>
                        <p class="mt-2 text-lg font-semibold text-slate-900">Informasi jam kerja</p>
                    </div>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl bg-slate-50 p-5 text-slate-700 shadow-sm">
                        <p class="text-sm uppercase tracking-[0.22em] text-slate-500">Jam Masuk</p>
                        <p class="mt-3 text-xl font-semibold text-slate-900">{{ $checkInTime }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-5 text-slate-700 shadow-sm">
                        <p class="text-sm uppercase tracking-[0.22em] text-slate-500">Batas Terlambat</p>
                        <p class="mt-3 text-xl font-semibold text-slate-900">{{ $lateLimitTime }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-5 text-slate-700 shadow-sm">
                        <p class="text-sm uppercase tracking-[0.22em] text-slate-500">Jam Pulang</p>
                        <p class="mt-3 text-xl font-semibold text-slate-900">{{ $checkOutTime }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-5 text-slate-700 shadow-sm">
                        <p class="text-sm uppercase tracking-[0.22em] text-slate-500">Hari Kerja</p>
                        <p class="mt-3 text-xl font-semibold text-slate-900">{{ $setting?->work_days ?? 'Senin-Sabtu' }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Riwayat Absensi Terakhir</p>
                        <h2 class="mt-2 text-2xl font-semibold text-slate-900">5 Absensi Terakhir</h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        @if(!$showAll)
                            <a href="{{ route('history.attendance.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Lihat Semua Riwayat</a>
                        @else
                            <a href="{{ route('attendance.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Ringkas</a>
                        @endif
                    </div>
                </div>

                <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200">
                    @if($historyData->count() > 0)
                        <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.16em]">Tanggal</th>
                                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.16em]">Jam Masuk</th>
                                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.16em]">Jam Pulang</th>
                                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-[0.16em]">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($historyData as $attendance)
                                    @php
                                        $badgeClass = 'bg-emerald-100 text-emerald-700';
                                        if ($attendance->status === 'terlambat') {
                                            $badgeClass = 'bg-amber-100 text-amber-700';
                                        } elseif ($attendance->status === 'izin') {
                                            $badgeClass = 'bg-sky-100 text-sky-700';
                                        } elseif ($attendance->status === 'sakit') {
                                            $badgeClass = 'bg-rose-100 text-rose-700';
                                        }
                                    @endphp
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->formatted_tanggal }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->formatted_jam_masuk }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->formatted_jam_pulang }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $badgeClass }}">{{ ($attendance->status == 'alpha' || $attendance->status == 'tidak_hadir') ? 'Tidak Hadir' : ucfirst($attendance->status) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center py-16">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl bg-slate-100 text-2xl text-slate-600">📭</div>
                            <h3 class="mt-6 text-xl font-semibold text-slate-900">Belum Ada Data Absensi</h3>
                            <p class="mt-2 text-sm text-slate-500">Silakan mulai absensi untuk melihat riwayat aktivitas Anda.</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
