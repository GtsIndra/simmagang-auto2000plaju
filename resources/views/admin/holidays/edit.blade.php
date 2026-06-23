<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-3xl shadow">
                <h1 class="text-2xl font-semibold">Ubah Tanggal Libur</h1>
                <form action="{{ route('admin.holidays.update', $holiday) }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="text-sm">Tanggal</label>
                        <input type="date" name="date" class="w-full rounded-2xl border px-4 py-2" value="{{ $holiday->date->format('Y-m-d') }}" required />
                    </div>
                    <div>
                        <label class="text-sm">Nama Libur</label>
                        <input type="text" name="name" class="w-full rounded-2xl border px-4 py-2" value="{{ $holiday->name }}" required />
                    </div>
                    <div>
                        <label class="text-sm">Keterangan</label>
                        <textarea name="description" class="w-full rounded-2xl border px-4 py-2">{{ $holiday->description }}</textarea>
                    </div>
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.holidays.index') }}" class="inline-flex items-center rounded-2xl border px-4 py-2">Batal</a>
                        <button class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
