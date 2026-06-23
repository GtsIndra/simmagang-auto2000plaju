<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-6">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col gap-4 rounded-[2rem] bg-white p-6 shadow-xl ring-1 ring-slate-200 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Pengajuan Izin / Sakit</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900">Form Permohonan</h1>
                    <p class="mt-2 text-sm text-slate-500">Ajukan izin atau sakit tanpa mencampur dengan proses absensi.</p>
                </div>
                <a href="{{ route('attendance.form') }}" class="inline-flex items-center justify-center rounded-3xl border border-slate-200 bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">Kembali ke Form Absensi</a>
            </div>

            @if(session('success') || session('error'))
                <div class="rounded-3xl border px-5 py-4 text-sm shadow-sm {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    {{ session('success') ?? session('error') }}
                </div>
            @endif

            <div class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                <form method="POST" action="{{ route('attendance.request') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Jenis Pengajuan</label>
                        <select name="type" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Tanggal</label>
                        <input type="date" name="date" value="{{ now()->format('Y-m-d') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Alasan</label>
                        <textarea name="reason" rows="5" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" placeholder="Jelaskan alasan izin atau sakit Anda..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Upload Bukti (Opsional)</label>
                        <input type="file" name="proof" accept="image/*,.pdf" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 shadow-sm" />
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('attendance.form') }}" class="inline-flex items-center justify-center rounded-3xl border border-slate-200 bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-200">Batal</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-3xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-indigo-700">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
