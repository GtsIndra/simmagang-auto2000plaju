<x-app-layout>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}

        <div class="bg-gradient-to-r from-cyan-600 to-blue-700 text-white p-8 rounded-3xl shadow-xl mb-8">

            <h1 class="text-4xl font-bold">

                Rekap Absensi

            </h1>

            <p class="mt-2 text-cyan-100">

                Analisis Kehadiran Peserta Magang AUTO2000 Plaju

            </p>

        </div>

        {{-- FILTER --}}

        <div class="bg-white rounded-3xl shadow-xl p-6 mb-8">

            <h2 class="text-2xl font-bold mb-6">

                Filter Periode

            </h2>

            <form method="GET"
                action="{{ route('admin.report') }}">

                <div class="grid md:grid-cols-4 gap-4">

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

                    <div>

                        <label class="font-semibold block mb-2">

                            Peserta

                        </label>

                        <select
                            name="user_id"
                            class="w-full border rounded-xl px-4 py-3">

                            <option value="">
                                Semua Peserta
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

                    <div class="flex items-end">

                        <button
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold">

                            Terapkan Filter

                        </button>

                    </div>

                </div>

            </form>

        </div>

        {{-- MONTHLY EXPORT (removed - duplicate UI moved to Rekap Laporan) --}}

        {{-- INSIGHT --}}

        <div class="grid md:grid-cols-4 gap-6 mb-8">

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <p class="text-gray-500 text-sm uppercase">

                    Total Kehadiran

                </p>

                <h2 class="text-4xl font-bold text-blue-600 mt-3">

                    {{ $totalAttendance }}

                </h2>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <p class="text-gray-500 text-sm uppercase">

                    Persentase Hadir

                </p>

                <h2 class="text-4xl font-bold text-green-600 mt-3">

                    {{ $persentase }}%

                </h2>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <p class="text-gray-500 text-sm uppercase">

                    Peserta Terbaik

                </p>

                <h2 class="text-xl font-bold text-purple-600 mt-3">

                    {{ $topPerformer->name ?? '-' }}

                </h2>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <p class="text-gray-500 text-sm uppercase">

                    Tidak Hadir Terbanyak

                </p>

                <h2 class="text-xl font-bold text-red-600 mt-3">

                    {{ $mostAbsent->name ?? '-' }}

                </h2>

                <div class="text-sm text-gray-500 mt-2">
                    {{ $mostAbsent->absent_count ?? 0 }} Tidak Hadir
                </div>

            </div>

        </div>

        {{-- GRAFIK + TOP 3 --}}

        <div class="grid md:grid-cols-2 gap-6 mb-8">

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <h2 class="text-2xl font-bold mb-6">

                    Grafik Kehadiran

                </h2>

                <div class="max-w-xs mx-auto">

                    <canvas id="reportChart"></canvas>

                </div>
                <div id="reportChartSummary" class="mt-4 text-center text-sm text-gray-600"></div>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-6">

                <h2 class="text-2xl font-bold mb-6">

                    Top Performer

                </h2>

                <div class="space-y-4">

                    @foreach($topThree as $index => $user)

                        <div class="flex justify-between items-center border-b pb-3">

                            <div>

                                @if($index == 0)
                                    🥇
                                @elseif($index == 1)
                                    🥈
                                @else
                                    🥉
                                @endif

                                {{ $user->name }}

                            </div>

                            <div class="font-bold text-green-600">

                                {{ $user->hadir_count }} Hadir

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

        {{-- LAPORAN USER --}}

        @if($selectedUser)

        <div class="bg-white rounded-3xl shadow-xl p-6 mb-8">

            <h2 class="text-2xl font-bold mb-6">

                Laporan Peserta

            </h2>

            <div class="grid md:grid-cols-4 gap-6">

                <div>

                    <p class="text-gray-500">

                        Nama

                    </p>

                    <h3 class="font-bold text-lg">

                        {{ $selectedUser->name }}

                    </h3>

                </div>

                <div>

                    <p class="text-gray-500">

                        Total Hadir

                    </p>

                    <h3 class="font-bold text-green-600 text-lg">

                        {{ $selectedUser->attendances->where('status','hadir')->count() }}

                    </h3>

                </div>

                <div>

                    <p class="text-gray-500">

                        Total Terlambat

                    </p>

                    <h3 class="font-bold text-red-600 text-lg">

                        {{ $selectedUser->attendances->where('status','terlambat')->count() }}

                    </h3>

                </div>

                <div>

                    <p class="text-gray-500">

                        Total Absensi

                    </p>

                    <h3 class="font-bold text-blue-600 text-lg">

                        {{ $selectedUser->attendances->count() }}

                    </h3>

                </div>

            </div>

        </div>

        @endif

        {{-- REKAP LAPORAN --}}

        <div class="bg-white rounded-3xl shadow-xl p-6">

            <h2 class="text-2xl font-bold mb-6">Rekap Laporan</h2>

            <div class="grid grid-cols-3 gap-4">
                <a href="{{ route('admin.report.daily') }}" class="inline-flex items-center justify-center bg-sky-600 hover:bg-sky-700 text-white px-6 py-4 rounded-2xl font-bold">Rekap Harian</a>
                <a href="{{ route('admin.report.weekly') }}" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-4 rounded-2xl font-bold">Rekap Mingguan</a>
                <a href="{{ route('admin.report.monthly') }}" class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-4 rounded-2xl font-bold">Rekap Bulanan</a>
            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('reportChart');

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Hadir','Terlambat','Izin','Sakit','Tidak Hadir'],
        datasets: [{
            data: @json($chartData),
            backgroundColor: ['#22c55e','#ef4444','#f59e0b','#6366f1','#6b7280']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: { enabled: true }
        }
    }
});

// Summary: total and percentages
(() => {
    const data = @json($chartData);
    const labels = ['Hadir','Terlambat','Izin','Sakit','Tidak Hadir'];
    const total = data.reduce((s, v) => s + (v || 0), 0);
    const el = document.getElementById('reportChartSummary');
    if (!el) return;
    if (total === 0) {
        el.textContent = 'Tidak ada data untuk periode ini.';
        return;
    }
    const parts = labels.map((lab, i) => `${lab}: ${data[i] || 0} (${Math.round(((data[i]||0)/total)*100)}%)`);
    el.innerHTML = `<div class="font-semibold">Total: ${total}</div><div class="mt-1">${parts.join(' · ')}</div>`;
})();

</script>

</x-app-layout>