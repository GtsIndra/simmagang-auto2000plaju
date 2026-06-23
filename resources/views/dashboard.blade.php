<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- HERO SECTION --}}
            <section class="rounded-3xl bg-gradient-to-r from-sky-700 via-indigo-700 to-violet-700 p-8 text-white shadow-2xl overflow-hidden">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl space-y-4">
                        <p class="text-sm uppercase tracking-[0.2em] text-sky-200">Dashboard User V2</p>
                        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight">Halo, {{ $user->name }}</h1>
                        <p class="text-base sm:text-lg text-slate-100 max-w-2xl">Selamat datang di dashboard absensi kamu. Pantau status hadir, jadwal, dan pengumuman dengan tampilan yang lebih modern.</p>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center rounded-2xl bg-white/15 px-4 py-2 text-sm font-medium text-white ring-1 ring-white/20">Role Peserta: {{ ucfirst($user->role) }}</span>
                            <span class="inline-flex items-center rounded-2xl bg-white/15 px-4 py-2 text-sm font-medium text-white ring-1 ring-white/20">Tanggal: {{ now()->translatedFormat('l, d F Y') }}</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl bg-white/10 border border-white/15 p-5 shadow-lg">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-200">Status Hari Ini</p>
                            <p class="mt-3 text-3xl font-semibold text-white">{{ $todayStatus }}</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 border border-white/15 p-5 shadow-lg">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-200">Persentase Kehadiran</p>
                            <p class="mt-3 text-3xl font-semibold text-white">{{ $attendancePercentage }}%</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- STATISTIK PESERTA --}}
            <section class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm uppercase tracking-[0.16em] text-slate-500">Total Absensi</p>
                    <p class="mt-5 text-4xl font-semibold text-slate-900">{{ $totalAbsensi }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm uppercase tracking-[0.16em] text-slate-500">Total Hadir</p>
                    <p class="mt-5 text-4xl font-semibold text-emerald-600">{{ $totalHadir }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm uppercase tracking-[0.16em] text-slate-500">Total Terlambat</p>
                    <p class="mt-5 text-4xl font-semibold text-rose-600">{{ $totalTerlambat }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm uppercase tracking-[0.16em] text-slate-500">Persentase Kehadiran</p>
                    <p class="mt-5 text-4xl font-semibold text-slate-900">{{ $attendancePercentage }}%</p>
                </div>
            </section>

            <section class="grid gap-6 xl:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Status Absensi Hari Ini</p>
                            <h2 class="mt-2 text-2xl font-semibold text-slate-900">Ringkasan Hari Ini</h2>
                        </div>
                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">{{ $todayStatus }}</span>
                    </div>
                    <div class="mt-6 space-y-4">
                        @if(!empty($isHoliday))
                            <div class="rounded-3xl bg-slate-50 p-6 text-center text-slate-700">
                                <p class="text-lg font-semibold">Hari Libur - Absensi tidak diperlukan</p>
                                <p class="mt-2 text-sm text-slate-500">{{ $holiday->name }}@if($holiday->description) — {{ $holiday->description }}@endif</p>
                            </div>
                        @elseif($activeLeaveRequest)
                            <div class="rounded-3xl bg-slate-50 p-6 text-center text-slate-700">
                                <p class="text-lg font-semibold">{{ $todayStatus }}</p>
                                <p class="mt-2 text-sm text-slate-500">Anda telah mengajukan {{ ucfirst($activeLeaveRequest->type) }} untuk hari ini sehingga absensi tidak diperlukan.</p>
                            </div>
                        @elseif($todayAttendance)
                            <div class="grid gap-4 sm:grid-cols-3">
                                <div class="rounded-3xl bg-slate-50 p-4">
                                    <p class="text-sm text-slate-500">Status</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ ($todayAttendance->status == 'alpha' || $todayAttendance->status == 'tidak_hadir') ? 'Tidak Hadir' : ucfirst($todayAttendance->status ?? 'Hadir') }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-4">
                                    <p class="text-sm text-slate-500">Masuk</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $todayAttendance->jam_masuk ? substr($todayAttendance->jam_masuk, 0, 5) : '--:--' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-4">
                                    <p class="text-sm text-slate-500">Pulang</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $todayAttendance->jam_pulang ? substr($todayAttendance->jam_pulang, 0, 5) : 'Belum Check Out' }}</p>
                                </div>
                            </div>
                        @else
                            <div class="rounded-3xl bg-slate-50 p-6 text-center text-slate-700">
                                <p class="text-lg font-semibold">Belum Absen</p>
                                <p class="mt-2 text-sm text-slate-500">Silakan lakukan check-in untuk memulai absensi hari ini.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Informasi Jadwal Absensi</p>
                            <h2 class="mt-2 text-2xl font-semibold text-slate-900">Jadwal Kerja</h2>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Jam Masuk</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $checkInTime }}</p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Batas Terlambat</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $lateLimitTime }}</p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Jam Pulang</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $checkOutTime }}</p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-5">
                            <p class="text-sm text-slate-500">Hari Kerja</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $setting?->work_days ?? 'Senin-Sabtu' }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Pengumuman</p>
                                <h2 class="mt-2 text-2xl font-semibold text-slate-900">Informasi Penting</h2>
                            </div>
                        </div>
                        <div class="mt-6 rounded-3xl bg-slate-50 p-5 text-slate-700 min-h-[160px]">
                            @if(!empty($setting) && !empty($setting->announcement))
                                <p class="text-sm leading-relaxed">{{ $setting->announcement }}</p>
                            @else
                                <p class="text-sm text-slate-500">Belum ada pengumuman untuk saat ini.</p>
                            @endif
                        </div>
                    </div>
                    <div class="mt-6">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Progress Kehadiran</p>
                        <div class="mt-4 rounded-3xl bg-slate-100 p-4">
                            <div class="mb-3 flex items-center justify-between gap-4">
                                <span class="text-sm font-semibold text-slate-900">Kehadiran Saya</span>
                                <span class="text-sm font-semibold text-slate-700">{{ $attendancePercentage }}%</span>
                            </div>
                            <div class="h-4 overflow-hidden rounded-full bg-slate-200">
                                <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-sky-500" style="width: {{ $attendancePercentage }}%;"></div>
                            </div>
                            <p class="mt-3 text-sm text-slate-500">Berdasarkan total hadir dibanding total absensi.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Riwayat Absensi Terakhir</p>
                        <h2 class="mt-2 text-2xl font-semibold text-slate-900">5 Absensi Terakhir</h2>
                    </div>
                    <a href="{{ route('attendance.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Lihat Semua Riwayat</a>
                </div>
                <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200">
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
                            @forelse($recentAttendances as $attendance)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->formatted_tanggal }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->formatted_jam_masuk }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->formatted_jam_pulang }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $attendance->status == 'hadir' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                            {{ ucfirst($attendance->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">Belum ada data absensi terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
