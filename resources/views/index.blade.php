<x-app-layout>
    <div class="p-6">

        <h2 class="text-xl font-bold">Absensi Magang</h2>

        <form method="POST" action="{{ route('attendance.checkIn') }}">
            @csrf
            <button class="bg-green-600 text-white px-4 py-2 rounded mt-3">
                Absen Masuk
            </button>
        </form>

        <hr class="my-5">

        <h3>Riwayat Absensi</h3>

        <ul>
            @foreach($data as $d)
                <li>
                    {{ $d->tanggal }} | {{ $d->jam_masuk }} | {{ $d->status }}
                </li>
            @endforeach
        </ul>

    </div>
</x-app-layout>