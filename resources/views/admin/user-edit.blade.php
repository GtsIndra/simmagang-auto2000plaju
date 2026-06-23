<x-app-layout>
    <div class="p-6">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="bg-gradient-to-r from-blue-600 to-sky-700 text-white p-8 rounded-3xl shadow-xl">
                <h1 class="text-4xl font-bold">Edit Pengguna</h1>
                <p class="mt-2 text-blue-100">Perbarui detail akun pengguna dan ubah perannya.</p>
            </div>

            <div class="rounded-3xl bg-white p-8 shadow-xl border border-slate-200">
                <div class="flex items-center justify-between gap-3 mb-8">
                    <div>
                        <h2 class="text-2xl font-semibold text-slate-900">Form Edit Pengguna</h2>
                        <p class="mt-1 text-slate-500">Perhatikan bahwa email harus unik serta password bersifat opsional.</p>
                    </div>
                    <a href="{{ route('admin.users') }}" class="inline-flex items-center rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Kembali ke Daftar</a>
                </div>

                @if($errors->any())
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                        <ul class="space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6 sm:grid-cols-2">
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700">Nama</span>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Nama lengkap" required />
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700">Email</span>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="email@domain.com" required />
                        </label>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700">Role</span>
                            <select name="role" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">Pilih role</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                            </select>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700">Password Baru</span>
                            <input type="password" name="password" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" placeholder="Kosongkan jika tidak ingin mengganti password" />
                        </label>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <a href="{{ route('admin.users') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Batal</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Perbarui User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
