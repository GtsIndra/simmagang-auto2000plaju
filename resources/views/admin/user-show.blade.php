<x-app-layout>
    <div class="p-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-gradient-to-r from-blue-600 to-sky-700 text-white p-8 rounded-3xl shadow-xl">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-4xl font-bold">Detail Pengguna</h1>
                        <p class="mt-2 text-blue-100 max-w-2xl">Informasi lengkap pengguna dan ringkasan absensi.</p>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('admin.users') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">Kembali ke Data Pengguna</a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Edit Pengguna</a>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
                <div class="space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex items-center gap-5">
                                <img src="{{ $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) : asset('favicon/logo.png') }}" alt="Foto Profil" class="h-28 w-28 rounded-3xl object-cover border border-slate-200" />
                                <div>
                                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">{{ $user->role === 'admin' ? 'Admin' : 'Peserta' }}</p>
                                    <h2 class="mt-2 text-3xl font-semibold text-slate-900">{{ $user->name ?? '-' }}</h2>
                                    <p class="mt-1 text-sm text-slate-500">Bergabung sejak {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}</p>
                                </div>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Total Absensi</p>
                                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $totalAbsensi }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Status Akun</p>
                                    <p class="mt-3 text-3xl font-semibold text-slate-900">Aktif</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <h3 class="text-xl font-semibold text-slate-900">Profil {{ $user->role === 'admin' ? 'Admin' : 'Peserta' }}</h3>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Nama Lengkap</p>
                                <p class="mt-2 text-slate-900">{{ $user->name ?? '-' }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Email</p>
                                <p class="mt-2 text-slate-900">{{ $user->email ?? '-' }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">No HP</p>
                                <p class="mt-2 text-slate-900">{{ $user->phone ?? '-' }}</p>
                            </div>
                            @if($user->role !== 'admin')
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Divisi Magang</p>
                                    <p class="mt-2 text-slate-900">{{ $user->divisi_magang ?? '-' }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($user->role !== 'admin')
                        <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                            <h3 class="text-xl font-semibold text-slate-900">Informasi Akademik</h3>
                            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">NIM/NISN</p>
                                    <p class="mt-2 text-slate-900">{{ $user->nim ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Jurusan</p>
                                    <p class="mt-2 text-slate-900">{{ $user->jurusan ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Semester</p>
                                    <p class="mt-2 text-slate-900">{{ $user->semester ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Asal Kampus</p>
                                    <p class="mt-2 text-slate-900">{{ $user->asal_kampus ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <h3 class="text-xl font-semibold text-slate-900">Statistik Kehadiran</h3>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Total Hadir</p>
                                <p class="mt-2 text-3xl font-semibold text-emerald-700">{{ $totalHadir }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Total Terlambat</p>
                                <p class="mt-2 text-3xl font-semibold text-amber-700">{{ $totalTerlambat }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Total Izin</p>
                                <p class="mt-2 text-3xl font-semibold text-blue-700">{{ $totalIzin }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Total Sakit</p>
                                <p class="mt-2 text-3xl font-semibold text-rose-700">{{ $totalSakit }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-xl font-semibold text-slate-900">5 Absensi Terakhir</h3>
                                <p class="mt-1 text-sm text-slate-500">Riwayat hadir terakhir untuk pengguna ini.</p>
                            </div>
                        </div>

                        <div class="mt-6 overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-100 text-left text-slate-700">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                                        <th class="px-4 py-3 font-semibold">Jam Masuk</th>
                                        <th class="px-4 py-3 font-semibold">Jam Pulang</th>
                                        <th class="px-4 py-3 font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white">
                                    @forelse($recentAttendances as $attendance)
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-4 py-3 text-slate-700">{{ $attendance->tanggal ? \Carbon\Carbon::parse($attendance->tanggal)->translatedFormat('d M Y') : '-' }}</td>
                                            <td class="px-4 py-3 text-slate-700">{{ $attendance->jam_masuk ?? '-' }}</td>
                                            <td class="px-4 py-3 text-slate-700">{{ $attendance->jam_pulang ?? '-' }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $attendance->status === 'hadir' ? 'bg-emerald-100 text-emerald-700' : ($attendance->status === 'terlambat' ? 'bg-amber-100 text-amber-700' : ($attendance->status === 'izin' ? 'bg-blue-100 text-blue-700' : ($attendance->status === 'sakit' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700'))) }}">
                                                    {{ $attendance->status ? (($attendance->status == 'alpha' || $attendance->status == 'tidak_hadir') ? 'Tidak Hadir' : ucfirst($attendance->status)) : '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data absensi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
