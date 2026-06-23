<x-app-layout>
    <div class="p-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-gradient-to-r from-blue-600 to-sky-700 text-white p-8 rounded-3xl shadow-xl">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-4xl font-bold">Detail Pengajuan</h1>
                        <p class="mt-2 text-blue-100 max-w-2xl">Lihat data peserta dan detail pengajuan.</p>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('admin.attendance') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">Kembali ke Data Absensi</a>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[1fr_1.2fr]">
                <div class="space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <h3 class="text-xl font-semibold text-slate-900">Data Peserta</h3>
                        <div class="mt-6 flex flex-col gap-6 sm:flex-row">
                            <img src="{{ $leaveRequest->user && $leaveRequest->user->profile_photo_path ? asset('storage/' . $leaveRequest->user->profile_photo_path) : asset('favicon/logo.png') }}" alt="Foto Profil" class="h-28 w-28 rounded-3xl border border-slate-200 object-cover" />
                            <div class="grid flex-1 gap-4 sm:grid-cols-2">
                                <div class="rounded-3xl bg-slate-50 p-5 sm:col-span-2">
                                    <p class="text-sm text-slate-500">Nama</p>
                                    <p class="mt-2 text-xl font-semibold text-slate-900">{{ $leaveRequest->user->name ?? '-' }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $leaveRequest->user->email ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">NIM/NISN</p>
                                    <p class="mt-2 text-slate-900">{{ $leaveRequest->user->nim ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5">
                                    <p class="text-sm text-slate-500">Jurusan</p>
                                    <p class="mt-2 text-slate-900">{{ $leaveRequest->user->jurusan ?? '-' }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-5 sm:col-span-2">
                                    <p class="text-sm text-slate-500">Divisi Magang</p>
                                    <p class="mt-2 text-slate-900">{{ $leaveRequest->user->divisi_magang ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                        <h3 class="text-xl font-semibold text-slate-900">Data Pengajuan</h3>
                        <div class="mt-6 grid gap-4">
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Jenis Pengajuan</p>
                                <p class="mt-2 text-slate-900">{{ ucfirst($leaveRequest->type) }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Tanggal</p>
                                <p class="mt-2 text-slate-900">{{ $leaveRequest->date ? $leaveRequest->date->translatedFormat('d F Y') : '-' }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Alasan</p>
                                <p class="mt-2 whitespace-pre-line text-slate-900">{{ $leaveRequest->reason }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5">
                                <p class="text-sm text-slate-500">Lampiran</p>
                                @if($leaveRequest->proof_path)
                                    <a href="{{ asset('storage/' . $leaveRequest->proof_path) }}" target="_blank" class="mt-2 inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">Lihat Lampiran</a>
                                @else
                                    <p class="mt-2 text-slate-500">Tidak ada lampiran.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
