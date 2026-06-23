<x-app-layout>
<div class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-3xl shadow-xl p-6 mb-6">
            <h1 class="text-2xl font-bold">Rekap Mingguan</h1>
            <form class="mt-4 grid grid-cols-4 gap-4" method="GET" action="{{ route('admin.report.weekly') }}">
                <div>
                    <label class="block text-sm font-semibold">Tanggal Awal</label>
                    <input type="date" name="start_date" value="{{ $start }}" class="w-full border rounded-xl px-4 py-2" />
                </div>
                <div>
                    <label class="block text-sm font-semibold">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ $end }}" class="w-full border rounded-xl px-4 py-2" />
                </div>
                <div class="flex items-end">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-xl">Tampilkan</button>
                </div>
                <div class="flex items-end space-x-2">
                    <a href="{{ route('admin.report.export.weekly', ['start_date' => $start, 'end_date' => $end]) }}" class="bg-green-600 text-white px-4 py-2 rounded-xl">Export Excel</a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-6 mb-6">
            <h2 class="text-lg font-semibold">Tabel Rekap Mingguan</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-max w-full text-sm table-auto border-collapse">
                    <thead>
                        <tr class="text-left text-slate-500 bg-slate-50">
                            <th class="py-2 px-3 sticky left-0 z-30 bg-white" style="width:56px;">No</th>
                            <th class="py-2 px-3 sticky z-30 bg-white" style="width:260px; left:56px;">Nama Peserta</th>
                            <th class="py-2 px-3 sticky z-30 bg-white" style="width:140px; left:316px;">NIM/NISN</th>
                            @foreach($dates as $d)
                                <th class="py-2 px-2">{{ \Carbon\Carbon::parse($d)->format('j') }}</th>
                            @endforeach
                            <th class="py-2 px-3">Total H</th>
                            <th class="py-2 px-3">Total T</th>
                            <th class="py-2 px-3">Total I</th>
                            <th class="py-2 px-3">Total S</th>
                            <th class="py-2 px-3">Total A</th>
                            <th class="py-2 px-3">Persentase Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr class="border-t">
                                <td class="py-2 px-3 sticky left-0 bg-white z-20" style="width:56px;">{{ $row->no }}</td>
                                <td class="py-2 px-3 sticky bg-white z-20" style="width:260px; left:56px">{{ $row->user->name }}</td>
                                <td class="py-2 px-3 sticky bg-white z-20" style="width:140px; left:316px">{{ $row->user->nim ?? '' }}</td>
                                @foreach($row->codes as $code)
                                    <td class="py-2 px-2">
                                        @if($code === 'H')
                                            <span class="inline-block bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-semibold">H</span>
                                        @elseif($code === 'T')
                                            <span class="inline-block bg-orange-100 text-orange-800 px-2 py-0.5 rounded-full font-semibold">T</span>
                                        @elseif($code === 'I')
                                            <span class="inline-block bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full font-semibold">I</span>
                                        @elseif($code === 'S')
                                            <span class="inline-block bg-sky-100 text-sky-800 px-2 py-0.5 rounded-full font-semibold">S</span>
                                        @elseif($code === 'A')
                                            <span class="inline-block bg-red-100 text-red-800 px-2 py-0.5 rounded-full font-semibold">A</span>
                                        @elseif($code === 'L')
                                            <span class="inline-block bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full">-</span>
                                        @else
                                            <span class="inline-block bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full">{{ $code }}</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="py-2 px-3">{{ $row->totalH }}</td>
                                <td class="py-2 px-3">{{ $row->totalT }}</td>
                                <td class="py-2 px-3">{{ $row->totalI }}</td>
                                <td class="py-2 px-3">{{ $row->totalS }}</td>
                                <td class="py-2 px-3">{{ $row->totalA }}</td>
                                <td class="py-2 px-3">{{ $row->percentage }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
