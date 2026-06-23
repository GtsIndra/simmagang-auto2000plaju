<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div>
                <a href="{{ route('participant.rekap.index') }}" class="inline-block text-sm text-blue-600 hover:text-blue-700 font-medium mb-3">← Kembali ke Rekap</a>
                <h2 class="font-semibold text-2xl text-gray-800">Rekap Bulanan</h2>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <div class="grid grid-cols-1 md:grid-cols-[220px,140px,auto] gap-4 items-end">
                    <form method="GET" class="contents">
                        <div>
                            <label class="text-sm text-gray-500">Bulan</label>
                            <select name="month" class="mt-1 block w-full border rounded-xl px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                @php
                                    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                @endphp
                                @foreach($months as $index => $monthName)
                                    <option value="{{ $index + 1 }}" {{ ($month ?? now()->month) == $index + 1 ? 'selected' : '' }}>{{ $monthName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-sm text-gray-500">Tahun</label>
                            <input type="number" name="year" value="{{ $year ?? now()->year }}" class="mt-1 block w-full border rounded-xl px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Terapkan</button>
                            <a href="{{ route('participant.rekap.monthly') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 px-5 py-2 text-sm text-slate-700 hover:bg-slate-100">Reset</a>
                            <a href="{{ route('participant.rekap.monthly.export', ['month' => $month ?? now()->month, 'year' => $year ?? now()->year]) }}" class="inline-flex items-center justify-center rounded-xl bg-green-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-700">Export Excel</a>
                        </div>
                        
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 text-sm text-gray-600">
                            <tr>
                                <th class="px-6 py-3 text-left">No</th>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-left">Jam Masuk</th>
                                <th class="px-6 py-3 text-left">Jam Pulang</th>
                                <th class="px-6 py-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100 text-sm text-gray-700">
                            @forelse($rows as $i => $r)
                                <tr>
                                    <td class="px-6 py-4">{{ $i+1 }}</td>
                                    <td class="px-6 py-4">{{ $r->tanggal }}</td>
                                    <td class="px-6 py-4">{{ $r->jam_masuk }}</td>
                                    <td class="px-6 py-4">{{ $r->jam_pulang }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $s = $r->status;
                                            $badge = match($s) {
                                                'hadir' => 'bg-emerald-100 text-emerald-700',
                                                'terlambat' => 'bg-amber-100 text-amber-700',
                                                'izin' => 'bg-blue-100 text-blue-700',
                                                'sakit' => 'bg-purple-100 text-purple-700',
                                                'tidak_hadir', 'alpha' => 'bg-rose-100 text-rose-700',
                                                default => 'bg-slate-100 text-slate-700',
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">{{ $s ? ucfirst($s) : '-' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-500">Belum ada data absensi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>