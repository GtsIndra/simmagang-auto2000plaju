<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold">Detail Absensi</h2>
                <p class="text-sm text-gray-500">Informasi lengkap absensi.</p>
            </div>
            <a href="{{ route('history.attendance.index') }}" class="text-sm text-blue-600">Kembali</a>
        </div>

        <div class="mt-6 bg-white rounded-2xl shadow p-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Nama Peserta</p>
                    <p class="font-semibold">{{ $attendance->user->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Tanggal</p>
                    <p class="font-semibold">{{ $attendance->formatted_tanggal }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Status</p>
                    <p class="font-semibold">{{ ($attendance->status == 'alpha' || $attendance->status == 'tidak_hadir') ? 'Tidak Hadir' : ucfirst($attendance->status) }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Jam Masuk</p>
                    <p class="font-semibold">{{ $attendance->formatted_jam_masuk }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Jam Pulang</p>
                    <p class="font-semibold">{{ $attendance->formatted_jam_pulang }}</p>
                </div>
            </div>

            <div class="mt-6">
                <h3 class="font-semibold">Lokasi</h3>
                <p class="text-sm text-gray-600">Latitude: {{ $attendance->latitude ?? '-' }}</p>
                <p class="text-sm text-gray-600">Longitude: {{ $attendance->longitude ?? '-' }}</p>
                <p class="text-sm text-gray-600">Jarak: {{ $attendance->distance ? $attendance->distance . ' m' : '-' }}</p>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Foto Check In</p>
                    @if($attendance->checkin_photo)
                        <img src="{{ asset('storage/' . $attendance->checkin_photo) }}" class="mt-2 max-h-60 rounded" alt="Checkin Photo" />
                    @else
                        <p class="text-sm text-gray-500">-</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-gray-500">Foto Check Out</p>
                    @if($attendance->checkout_photo)
                        <img src="{{ asset('storage/' . $attendance->checkout_photo) }}" class="mt-2 max-h-60 rounded" alt="Checkout Photo" />
                    @else
                        <p class="text-sm text-gray-500">-</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
