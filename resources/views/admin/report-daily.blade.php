<x-app-layout>
<div class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-3xl shadow-xl p-6 mb-6">
            <h1 class="text-2xl font-bold">Rekap Harian</h1>
            <form class="mt-4 grid grid-cols-3 gap-4" method="GET" action="{{ route('admin.report.daily') }}">
                <div>
                    <label class="block text-sm font-semibold">Tanggal</label>
                    <input type="date" name="date" value="{{ $date }}" class="w-full border rounded-xl px-4 py-2" />
                </div>
                <div class="flex items-end">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-xl">Tampilkan</button>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('admin.report.export.daily', ['date' => $date]) }}" class="bg-green-600 text-white px-4 py-2 rounded-xl">Export Excel</a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-6">
            <h2 class="text-lg font-semibold">Rekap</h2>
            <div class="mt-4 overflow-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-slate-500">
                            <th class="py-2">No</th>
                            <th class="py-2">Nama</th>
                            <th class="py-2">NIM/NISN</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $i => $r)
                            <tr class="border-t">
                                <td class="py-2">{{ $i+1 }}</td>
                                <td class="py-2">{{ $r->user->name }}</td>
                                <td class="py-2">{{ $r->user->nim ?? '' }}</td>
                                <td class="py-2">{{ $r->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
