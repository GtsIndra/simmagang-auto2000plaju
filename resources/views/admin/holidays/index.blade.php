<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Pengaturan</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900">Kalender Libur</h1>
                    <p class="mt-2 text-sm text-slate-500">Kelola tanggal libur yang membuat absensi tidak diperlukan.</p>
                </div>
                <a href="{{ route('admin.holidays.create') }}" class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah Libur</a>
            </div>

            @if(session('success') || session('error'))
                <div class="rounded-3xl border px-5 py-4 text-sm shadow-sm {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    {{ session('success') ?? session('error') }}
                </div>
            @endif

            <div class="rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
                <table class="min-w-full text-sm text-slate-700">
                    <thead>
                        <tr class="text-left text-slate-500">
                            <th class="py-2">Tanggal</th>
                            <th class="py-2">Nama Libur</th>
                            <th class="py-2">Keterangan</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($holidays as $h)
                            <tr class="border-t">
                                <td class="py-3">{{ $h->date->format('Y-m-d') }}</td>
                                <td class="py-3">{{ $h->name }}</td>
                                <td class="py-3">{{ $h->description }}</td>
                                <td class="py-3">
                                    <a href="{{ route('admin.holidays.edit', $h) }}" class="inline-flex items-center rounded-2xl border px-3 py-1 text-sm">Ubah</a>
                                    <form action="{{ route('admin.holidays.destroy', $h) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus libur ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-flex items-center rounded-2xl border px-3 py-1 text-sm ml-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-500">Belum ada tanggal libur.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
