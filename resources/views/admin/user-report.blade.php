<x-app-layout>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}

        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-8 rounded-3xl shadow-xl mb-8">

            <h1 class="text-4xl font-bold">

                Rekap Peserta

            </h1>

            <p class="mt-2 text-blue-100">

                Analisis Kehadiran Peserta Magang

            </p>

        </div>

        {{-- FILTER --}}

        <div class="bg-white rounded-3xl shadow-xl p-6 mb-8">

            <form method="GET"
                action="{{ route('admin.user.report') }}">

                <div class="grid md:grid-cols-4 gap-4">

                    <div>

                        <label class="font-semibold block mb-2">

                            Peserta

                        </label>

                        <select
                            name="user_id"
                            class="w-full border rounded-xl px-4 py-3">

                            <option value="">
                                Pilih Peserta
                            </option>

                            @foreach($users as $user)

                                <option
                                    value="{{ $user->id }}"
                                    {{ request('user_id') == $user->id ? 'selected' : '' }}>

                                    {{ $user->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div>

                        <label class="font-semibold block mb-2">

                            Tanggal Awal

                        </label>

                        <input
                            type="date"
                            name="start_date"
                            value="{{ $startDate }}"
                            class="w-full border rounded-xl px-4 py-3">

                    </div>

                    <div>

                        <label class="font-semibold block mb-2">

                            Tanggal Akhir

                        </label>

                        <input
                            type="date"
                            name="end_date"
                            value="{{ $endDate }}"
                            class="w-full border rounded-xl px-4 py-3">

                    </div>

                    <div class="flex items-end">

                        <button
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold">

                            Tampilkan Laporan

                        </button>

                    </div>

                </div>

            </form>

        </div>

        @if($selectedUser)

        {{-- HERO USER --}}

        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-8 rounded-3xl shadow-xl mb-8">

            <div class="flex flex-col md:flex-row justify-between items-center">

                <div>

                    <h2 class="text-4xl font-bold">

                        {{ $selectedUser->name }}

                    </h2>

                    <p class="mt-2 text-blue-100">

                        Periode:
                        {{ $startDate }}
                        s/d
                        {{ $endDate }}

                    </p>

                </div>

                <div class="text-center md:text-right mt-6 md:mt-0">

                    <div class="text-5xl font-bold">

                        {{ $persentase }}%

                    </div>

                    <div class="text-blue-100">

                        Tingkat Kehadiran

                    </div>

                </div>

            </div>

        </div>

        {{-- KPI CARD --}}

            <div class="grid md:grid-cols-4 gap-6 mb-8">

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <div class="text-green-600 text-3xl">

                    ✅

                </div>

                <p class="text-gray-500 mt-2">

                    Hadir

                </p>

                <h2 class="text-4xl font-bold text-green-600 mt-3">

                    {{ $hadir }}

                </h2>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <div class="text-red-600 text-3xl">

                    ⚠

                </div>

                <p class="text-gray-500 mt-2">

                    Tidak Hadir

                </p>

                <h2 class="text-4xl font-bold text-red-600 mt-3">

                    {{ $tidakHadir }}

                </h2>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <div class="text-blue-600 text-3xl">

                    📊

                </div>

                <p class="text-gray-500 mt-2">

                    Total Absensi

                </p>

                <h2 class="text-4xl font-bold text-blue-600 mt-3">

                    {{ $total }}

                </h2>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <div class="text-purple-600 text-3xl">

                    🎯

                </div>

                <p class="text-gray-500 mt-2">

                    Persentase

                </p>

                <h2 class="text-4xl font-bold text-purple-600 mt-3">

                    {{ $persentase }}%

                </h2>

            </div>

        </div>

        {{-- PROGRESS BAR --}}

        <div class="bg-white rounded-3xl shadow-xl p-6 mb-8">

            <h2 class="text-2xl font-bold mb-6">

                Progress Kehadiran

            </h2>

            <div class="w-full bg-gray-200 rounded-full h-6">

                <div
                    class="bg-green-500 h-6 rounded-full"
                    style="width: {{ min(max($persentase,0),100) }}%">

                </div>

            </div>

            <div class="text-center mt-4">

                <span class="font-bold text-xl">

                    {{ $persentase }}%

                </span>

            </div>

        </div>

        {{-- INSIGHT + CHART --}}

        <div class="grid md:grid-cols-2 gap-6 mb-8">

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <h2 class="text-2xl font-bold mb-6">

                    Insight Kehadiran

                </h2>

                @if($persentase >= 90)

                    <div class="bg-green-50 border border-green-200 rounded-2xl p-5">

                        <h3 class="text-green-700 font-bold text-xl">

                            🏆 Sangat Disiplin

                        </h3>

                        <p class="mt-2 text-green-600">

                            Kehadiran sangat baik dan konsisten.

                        </p>

                    </div>

                @elseif($persentase >= 75)

                    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5">

                        <h3 class="text-yellow-700 font-bold text-xl">

                            👍 Cukup Baik

                        </h3>

                        <p class="mt-2 text-yellow-600">

                            Kehadiran masih dalam kategori baik.

                        </p>

                    </div>

                @else

                    <div class="bg-red-50 border border-red-200 rounded-2xl p-5">

                        <h3 class="text-red-700 font-bold text-xl">

                            ⚠ Perlu Perbaikan

                        </h3>

                        <p class="mt-2 text-red-600">

                            Kehadiran perlu ditingkatkan.

                        </p>

                    </div>

                @endif

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <h2 class="text-2xl font-bold mb-6">

                    Grafik Kehadiran

                </h2>

                <div class="max-w-sm mx-auto">

                    <canvas id="userChart"></canvas>

                </div>
                <div id="userChartSummary" class="mt-4 text-center text-sm text-gray-600"></div>

            </div>

        </div>

        {{-- RIWAYAT ABSENSI --}}

        <div class="bg-white rounded-3xl shadow-xl p-6">

            <div class="flex justify-between items-center mb-6">

                <h2 class="text-2xl font-bold">

                    Riwayat Absensi

                </h2>

                <div>
                    <a href="{{ route('admin.user.report.export') . '?' . http_build_query(request()->only('user_id','start_date','end_date')) }}" class="bg-green-600 text-white px-4 py-2 rounded-xl">Export Excel</a>
                </div>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead>

                        <tr class="bg-gray-100">

                            <th class="p-4 text-left">
                                Tanggal
                            </th>

                            <th class="p-4 text-left">
                                Jam Masuk
                            </th>

                            <th class="p-4 text-left">
                                Jam Pulang
                            </th>

                            <th class="p-4 text-left">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($attendances as $attendance)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-4">

                                {{ $attendance->tanggal }}

                            </td>

                            <td class="p-4">

                                {{ $attendance->jam_masuk }}

                            </td>

                            <td class="p-4">

                                {{ $attendance->jam_pulang ?? '-' }}

                            </td>

                            <td class="p-4">

                                @if($attendance->status == 'hadir')

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                        Hadir

                                    </span>

                                @elseif($attendance->status == 'terlambat')

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                                        Terlambat

                                    </span>

                                @else

                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">

                                        {{ ($attendance->status == 'alpha' || $attendance->status == 'tidak_hadir') ? 'Tidak Hadir' : ucfirst($attendance->status) }}

                                    </span>

                                @endif

                            </td>

                            
                        </tr>

                        @empty

                        <tr>

                            <td colspan="4"
                                class="text-center p-8 text-gray-500">

                                Tidak ada data absensi pada periode ini.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @endif

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@if($selectedUser)

<script>

const ctx = document.getElementById('userChart');

if(ctx){


    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Hadir','Terlambat','Izin','Sakit','Tidak Hadir'],
            datasets: [{
                data: [{{ $hadir }}, {{ $terlambat }}, {{ $izin }}, {{ $sakit }}, {{ $tidakHadir }}],
                backgroundColor: ['#22c55e','#ef4444','#f59e0b','#6366f1','#6b7280']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Summary
    (function(){
        const data = [{{ $hadir }}, {{ $terlambat }}, {{ $izin }}, {{ $sakit }}, {{ $tidakHadir }}];
        const labels = ['Hadir','Terlambat','Izin','Sakit','Tidak Hadir'];
        const total = data.reduce((s,v)=>s+(v||0),0);
        const el = document.getElementById('userChartSummary');
        if(!el) return;
        if(total === 0){ el.textContent = 'Tidak ada data untuk periode ini.'; return; }
        const parts = labels.map((lab,i)=>`${lab}: ${data[i]||0} (${Math.round(((data[i]||0)/total)*100)}%)`);
        el.innerHTML = `<div class="font-semibold">Total: ${total}</div><div class="mt-1">${parts.join(' · ')}</div>`;
    })();

}

</script>

@endif

</x-app-layout>
