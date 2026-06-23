<x-app-layout>
    @php
        $status = $attendance->status ?? '-';
        $badgeClass = match($status) {
            'hadir' => 'bg-emerald-100 text-emerald-700',
            'terlambat' => 'bg-amber-100 text-amber-700',
            'izin' => 'bg-blue-100 text-blue-700',
            'sakit' => 'bg-rose-100 text-rose-700',
            default => 'bg-slate-100 text-slate-700',
        };

        $duration = '-';
        if ($attendance->jam_masuk && $attendance->jam_pulang) {
            try {
                $in = \Carbon\Carbon::parse($attendance->tanggal . ' ' . $attendance->jam_masuk);
                $out = \Carbon\Carbon::parse($attendance->tanggal . ' ' . $attendance->jam_pulang);
                $duration = $in->diff($out)->format('%h jam %i menit');
            } catch (\Throwable $e) {
                $duration = '-';
            }
        }

        $hasGps = filled($attendance->latitude) && filled($attendance->longitude);
        $gpsStatus = $hasGps ? 'Tersedia' : 'Tidak Tersedia';
        $hasAttendancePhoto = filled($attendance->checkin_photo) || filled($attendance->checkout_photo);
    @endphp

    <div class="p-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-gradient-to-r from-blue-600 to-sky-700 text-white p-8 rounded-3xl shadow-xl">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h1 class="text-4xl font-bold">Detail Absensi</h1>
                        <p class="mt-2 text-blue-100 max-w-2xl">Informasi lengkap absensi peserta, lokasi, foto kehadiran, dan riwayat sistem.</p>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('admin.attendance') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">Kembali</a>
                        <button type="button" onclick="openEditModal({{ $attendance->id }})" class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Edit Absensi</button>
                        <form action="{{ route('admin.attendance.destroy', $attendance) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data absensi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-rose-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-600">Hapus Absensi</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[0.9fr_1.6fr]">
                <div class="space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <h3 class="text-xl font-semibold text-slate-900">Ringkasan Peserta</h3>
                        <div class="mt-6 flex flex-col gap-6 sm:flex-row xl:flex-col">
                            <img src="{{ $attendance->user && $attendance->user->profile_photo_path ? asset('storage/' . $attendance->user->profile_photo_path) : asset('favicon/logo.png') }}" alt="Foto Profil" class="h-32 w-32 rounded-3xl object-cover border border-slate-200" />

                            <div class="min-w-0 flex-1 space-y-4">
                                <div>
                                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Peserta</p>
                                    <h2 class="mt-2 text-3xl font-semibold text-slate-900 break-words">{{ $attendance->user->name ?? '-' }}</h2>
                                    <p class="mt-1 text-sm text-slate-500 break-words">{{ $attendance->user->email ?? '-' }}</p>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                                    <div class="rounded-3xl bg-slate-50 p-5">
                                        <p class="text-sm text-slate-500">Status</p>
                                        <span class="mt-3 inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                    </div>
                                    <div class="rounded-3xl bg-slate-50 p-5">
                                        <p class="text-sm text-slate-500">Durasi Kehadiran</p>
                                        <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $duration }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <h3 class="text-xl font-semibold text-slate-900">Informasi Sistem</h3>
                        <div class="mt-6 grid gap-4">
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Created At</p>
                                <p class="mt-2 text-slate-900">{{ $attendance->created_at ? $attendance->created_at->translatedFormat('d F Y H:i:s') : '-' }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Updated At</p>
                                <p class="mt-2 text-slate-900">{{ $attendance->updated_at ? $attendance->updated_at->translatedFormat('d F Y H:i:s') : '-' }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Dibuat Oleh</p>
                                <p class="mt-2 text-slate-900">{{ $attendance->user->name ?? 'System' }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Diubah Oleh</p>
                                <p class="mt-2 text-slate-900">{{ $attendance->updatedBy->name ?? 'System' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="grid gap-6 lg:grid-cols-2">
                        <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                            <h3 class="text-xl font-semibold text-slate-900">Data Absensi</h3>
                            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-1 2xl:grid-cols-2">
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Tanggal</p>
                                    <p class="mt-2 text-slate-900">{{ $attendance->tanggal ? \Carbon\Carbon::parse($attendance->tanggal)->translatedFormat('d F Y') : '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Jam Masuk</p>
                                    <p class="mt-2 text-slate-900">{{ $attendance->jam_masuk ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Jam Pulang</p>
                                    <p class="mt-2 text-slate-900">{{ $attendance->jam_pulang ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Status</p>
                                    <span class="mt-2 inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                            <h3 class="text-xl font-semibold text-slate-900">Lokasi GPS</h3>
                            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-1 2xl:grid-cols-2">
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Latitude</p>
                                    <p class="mt-2 text-slate-900 break-words">{{ $attendance->latitude ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Longitude</p>
                                    <p class="mt-2 text-slate-900 break-words">{{ $attendance->longitude ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Jarak dari Kantor</p>
                                    <p class="mt-2 text-slate-900">{{ $attendance->distance !== null ? $attendance->distance . ' Meter' : '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Status GPS</p>
                                    <p class="mt-2 text-slate-900">{{ $gpsStatus }}</p>
                                </div>
                            </div>

                            @if($hasGps)
                                <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ $attendance->latitude }},{{ $attendance->longitude }}" class="mt-5 inline-flex items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Buka Google Maps</a>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <h3 class="text-xl font-semibold text-slate-900">Foto Kehadiran</h3>
                                <p class="mt-1 text-sm text-slate-500">Preview foto check-in dan check-out peserta.</p>
                            </div>
                        </div>

                        @if($hasAttendancePhoto)
                            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                                @if($attendance->checkin_photo)
                                    <div>
                                        <p class="mb-3 text-sm font-semibold text-slate-700">Foto Check In</p>
                                        <img src="{{ asset('storage/' . $attendance->checkin_photo) }}" alt="Foto Check In" class="h-[420px] w-full rounded-3xl border border-slate-200 object-contain bg-slate-50" />
                                    </div>
                                @endif

                                @if($attendance->checkout_photo)
                                    <div>
                                        <p class="mb-3 text-sm font-semibold text-slate-700">Foto Check Out</p>
                                        <img src="{{ asset('storage/' . $attendance->checkout_photo) }}" alt="Foto Check Out" class="h-[420px] w-full rounded-3xl border border-slate-200 object-contain bg-slate-50" />
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                                <p class="text-sm font-semibold text-slate-700">Belum ada foto kehadiran</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="editModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-3xl bg-white shadow-2xl">
            <div class="rounded-t-3xl bg-gradient-to-r from-amber-600 to-orange-700 p-6 text-white">
                <h2 class="text-2xl font-bold">Edit Absensi</h2>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4 p-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Tanggal</label>
                    <input type="date" name="tanggal" id="editTanggal" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="editJamMasuk" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Jam Pulang</label>
                        <input type="time" name="jam_pulang" id="editJamPulang" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                    <select name="status" id="editStatus" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="hadir">Hadir</option>
                        <option value="terlambat">Terlambat</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="tidak_hadir">Tidak Hadir</option>

                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Foto Check-In (opsional)</label>
                    <input type="file" name="checkin_photo" id="editCheckinPhoto" accept="image/jpg,image/jpeg,image/png" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Foto Check-Out (opsional)</label>
                    <input type="file" name="checkout_photo" id="editCheckoutPhoto" accept="image/jpg,image/jpeg,image/png" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div class="flex justify-end gap-3 rounded-b-3xl bg-slate-50 px-6 py-4">
                    <button type="button" onclick="closeEditModal()" class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');

            modal.classList.remove('hidden');
            form.action = `/admin/attendance/${id}`;

            fetch(`/admin/attendance/${id}/json`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editTanggal').value = data.tanggal || '';
                    document.getElementById('editJamMasuk').value = data.jam_masuk ? data.jam_masuk.substring(0, 5) : '';
                    document.getElementById('editJamPulang').value = data.jam_pulang ? data.jam_pulang.substring(0, 5) : '';
                    document.getElementById('editStatus').value = data.status || 'hadir';
                })
                .catch(() => {
                    closeEditModal();
                    alert('Gagal memuat data absensi.');
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        document.getElementById('editForm').addEventListener('submit', function() {
            const jamMasuk = document.getElementById('editJamMasuk');
            const jamPulang = document.getElementById('editJamPulang');

            if (jamMasuk.value && jamMasuk.value.length === 5) {
                jamMasuk.value = `${jamMasuk.value}:00`;
            }

            if (jamPulang.value && jamPulang.value.length === 5) {
                jamPulang.value = `${jamPulang.value}:00`;
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeEditModal();
            }
        });
    </script>
</x-app-layout>
