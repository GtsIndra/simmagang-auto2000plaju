<x-app-layout>
    <div class="p-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-gradient-to-r from-blue-600 to-sky-700 text-white p-8 rounded-3xl shadow-xl">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-4xl font-bold">Data Pengguna</h1>
                        <p class="mt-2 text-blue-100 max-w-2xl">Kelola akun administrator dan peserta dengan cepat, lengkap dengan statistik dan pencarian.</p>
                    </div>
                    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-blue-700 shadow-lg transition hover:bg-blue-50">
                        + Tambah Pengguna
                    </a>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total User</p>
                    <p class="mt-4 text-4xl font-bold text-slate-900">{{ $totalUsers }}</p>
                    <p class="mt-2 text-sm text-slate-500">Semua akun terdaftar di sistem.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Admin</p>
                    <p class="mt-4 text-4xl font-bold text-blue-700">{{ $totalAdmin }}</p>
                    <p class="mt-2 text-sm text-slate-500">Akun dengan akses administrator.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Peserta</p>
                    <p class="mt-4 text-4xl font-bold text-emerald-700">{{ $totalPeserta }}</p>
                    <p class="mt-2 text-sm text-slate-500">Akun dengan peran peserta magang.</p>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">Daftar User</h2>
                        <p class="mt-1 text-slate-500">Cari pengguna berdasarkan nama atau email.</p>
                    </div>
                    <form class="flex w-full gap-3 md:w-1/2" method="GET" action="{{ route('admin.users') }}">
                        <label class="sr-only" for="search">Cari user</label>
                        <input id="search" name="search" type="text" value="{{ $search ?? '' }}" placeholder="Cari nama atau email..." class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Cari</button>
                        <a href="{{ route('admin.users') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Reset</a>
                        <a href="{{ route('admin.users', ['show_all' => 1]) }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Tampilkan Semua</a>
                    </form>
                </div>

                @if(session('success') || session('error'))
                    <div class="mt-6 rounded-2xl border px-4 py-4 text-sm shadow-sm {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                        {{ session('success') ?? session('error') }}
                    </div>
                @endif

                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-100 text-left text-slate-700">
                            <tr>
                                <th class="px-6 py-4 font-semibold">ID</th>
                                <th class="px-6 py-4 font-semibold">Nama</th>
                                <th class="px-6 py-4 font-semibold">Email</th>
                                <th class="px-6 py-4 font-semibold">Role</th>
                                <th class="px-6 py-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($users as $user)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 text-slate-700">#{{ $user->id }}</td>
                                    <td class="px-6 py-4 font-medium text-slate-900">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        @if($user->role === 'admin')
                                            <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Admin</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">User</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('admin.users.show', $user) }}" class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-slate-900">Detail</a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-blue-50 hover:text-blue-700">Edit</a>
                                        <button type="button" data-user-id="{{ $user->id }}" class="delete-user-button inline-flex items-center rounded-2xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-700">Hapus</button>
                                        <form id="delete-user-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Tidak ada pengguna yang ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(!($showAll ?? false))
                    <div class="mt-6">
                        {{ $users->withQueryString()->links() }}
                    </div>
                @else
                    <div class="mt-6 text-sm text-slate-600">
                        Menampilkan semua pengguna tanpa paginasi.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-user-button');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-user-id');
                    const form = document.getElementById('delete-user-form-' + userId);

                    Swal.fire({
                        title: 'Hapus pengguna?',
                        text: 'Aksi ini tidak dapat dikembalikan.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#2563eb',
                        cancelButtonColor: '#ef4444',
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-app-layout>