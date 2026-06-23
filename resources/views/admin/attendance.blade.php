<x-app-layout>
    <div class="p-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-8 rounded-3xl shadow-xl">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-4xl font-bold">Data Absensi</h1>
                        <p class="mt-2 text-blue-100 max-w-2xl">Kelola data kehadiran peserta, termasuk hadir, terlambat, izin, dan sakit.</p>
                    </div>
                </div>
            </div>
            
            <div class="grid gap-4 md:grid-cols-4">
                 <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Peserta Aktif</p>
                    <p class="mt-4 text-4xl font-bold text-blue-700">{{ $pesertaAktif }}</p>
                    <p class="mt-2 text-sm text-slate-500">Peserta yang terdaftar.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Hadir</p>
                    <p class="mt-4 text-4xl font-bold text-emerald-700">{{ $totalHadir }}</p>
                    <p class="mt-2 text-sm text-slate-500">Jumlah absensi hadir.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Terlambat</p>
                    <p class="mt-4 text-4xl font-bold text-amber-700">{{ $totalTerlambat }}</p>
                    <p class="mt-2 text-sm text-slate-500">Jumlah absensi terlambat.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Tidak Hadir</p>
                    <p class="mt-4 text-4xl font-bold text-gray-700">{{ $totalTidakHadir }}</p>
                    <p class="mt-2 text-sm text-slate-500">Jumlah absensi tidak hadir.</p>
                </div>
                
               
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
                <h2 class="text-xl font-semibold text-slate-900 mb-6">Riwayat Kehadiran</h2>

                <form method="GET" action="{{ route('admin.attendance') }}" class="mb-6 pb-6 border-b border-slate-200 space-y-4">
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Cari Nama / NIM / Email</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama, NIM, atau email..." class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                            <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">Semua Status</option>
                                <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="tidak_hadir" {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Awal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Akhir</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Cari</button>
                        <a href="{{ route('admin.attendance') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Reset</a>
                        <a href="{{ route('admin.attendance', ['show_all' => 1]) }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Tampilkan Semua</a>
                    </div>
                </form>

                @if(session('success') || session('error'))
                    <div class="mt-6 rounded-2xl border px-4 py-4 text-sm shadow-sm {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                        {{ session('success') ?? session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-100 text-left text-slate-700">
                            <tr>
                                <th class="px-6 py-4 font-semibold w-16">No</th>
                                <th class="px-6 py-4 font-semibold">Nama Peserta</th>
                                <th class="px-6 py-4 font-semibold">NIM/NISN</th>
                                <th class="px-6 py-4 font-semibold">Tanggal</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($data as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ method_exists($data, 'firstItem') ? (($data->firstItem() ?? 0) + $loop->index) : $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-900">{{ $item->user->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $item->user->nim ?: '-' }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $badgeClass = match($item->status) {
                                                'hadir' => 'bg-green-100 text-green-700',
                                                'terlambat' => 'bg-yellow-100 text-yellow-700',
                                                'izin' => 'bg-blue-100 text-blue-700',
                                                'sakit' => 'bg-purple-100 text-purple-700',
                                                'tidak_hadir' => 'bg-red-200 text-red-800',
                                                default => 'bg-slate-100 text-slate-700',
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass }}">{{ ucfirst($item->status) }}</span>
                                    </td>
                                    <td class="px-6 py-4 space-x-2">
                                        @if($item->source === 'leave_request')
                                            <a href="{{ route('admin.attendance.request.detail', $item->model) }}" class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-blue-50 hover:text-blue-700">Detail</a>
                                            <form action="{{ route('admin.attendance.request.destroy', $item->model) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-2xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-700">Hapus</button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.attendance.detail', $item->model) }}" class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-blue-50 hover:text-blue-700">Detail</a>
                                            <form action="{{ route('admin.attendance.destroy', $item->model) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data absensi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-2xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-700">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">Tidak ada data absensi yang ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($data instanceof \Illuminate\Contracts\Pagination\Paginator && $data->count() > 0)
                    <div class="mt-6">
                        {{ $data->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
