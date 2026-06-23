<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rekap Absensi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Hero -->
            <div
                class="mb-8 rounded-3xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 p-8 text-white shadow-xl">

                <h1 class="text-3xl font-bold">
                    Rekap Absensi Peserta
                </h1>

                <p class="mt-3 text-blue-100">
                    Lihat dan unduh laporan absensi berdasarkan periode
                    harian, mingguan, dan bulanan.
                </p>
            </div>

            <!-- Card Menu -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                <!-- Harian -->
                <a href="{{ route('participant.rekap.daily') }}"
                    class="group rounded-3xl bg-white p-8 shadow-lg border border-slate-100 hover:-translate-y-1 hover:shadow-2xl transition">

                    <div
                        class="w-16 h-16 rounded-2xl bg-sky-100 flex items-center justify-center text-3xl">
                        📅
                    </div>

                    <h3 class="mt-6 text-xl font-bold text-slate-900">
                        Rekap Harian
                    </h3>

                    <p class="mt-2 text-slate-500">
                        Lihat data absensi harian secara detail.
                    </p>

                    <div class="mt-6">
                        <span
                            class="inline-flex items-center rounded-xl bg-sky-600 px-4 py-2 text-sm font-semibold text-white">
                            Buka Rekap
                        </span>
                    </div>
                </a>

                <!-- Mingguan -->
                <a href="{{ route('participant.rekap.weekly') }}"
                    class="group rounded-3xl bg-white p-8 shadow-lg border border-slate-100 hover:-translate-y-1 hover:shadow-2xl transition">

                    <div
                        class="w-16 h-16 rounded-2xl bg-indigo-100 flex items-center justify-center text-3xl">
                        📈
                    </div>

                    <h3 class="mt-6 text-xl font-bold text-slate-900">
                        Rekap Mingguan
                    </h3>

                    <p class="mt-2 text-slate-500">
                        Ringkasan kehadiran peserta per minggu.
                    </p>

                    <div class="mt-6">
                        <span
                            class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">
                            Buka Rekap
                        </span>
                    </div>
                </a>

                <!-- Bulanan -->
                <a href="{{ route('participant.rekap.monthly') }}"
                    class="group rounded-3xl bg-white p-8 shadow-lg border border-slate-100 hover:-translate-y-1 hover:shadow-2xl transition">

                    <div
                        class="w-16 h-16 rounded-2xl bg-emerald-100 flex items-center justify-center text-3xl">
                        📊
                    </div>

                    <h3 class="mt-6 text-xl font-bold text-slate-900">
                        Rekap Bulanan
                    </h3>

                    <p class="mt-2 text-slate-500">
                        Laporan absensi bulanan lengkap dan siap diunduh.
                    </p>

                    <div class="mt-6">
                        <span
                            class="inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">
                            Buka Rekap
                        </span>
                    </div>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>