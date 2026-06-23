<x-guest-layout>
    <div class="mx-auto max-w-md overflow-hidden rounded-[2rem] border border-white/70 bg-white/90 shadow-2xl shadow-blue-900/10 backdrop-blur">
        <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-700 px-8 py-8 text-white">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                <img src="{{ asset('favicon/logo.png') }}" alt="Logo SIM Magang" class="h-14 w-14 rounded-2xl object-cover shadow-lg shadow-blue-950/20">
                <span>
                    <span class="block text-2xl font-black leading-6">SIM Magang</span>
                    <span class="block text-sm font-extrabold text-blue-100">AUTO<span class="text-red-300">2000</span> Plaju</span>
                </span>
            </a>
            <div class="mt-8">
                <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-200">Enterprise Attendance System</p>
                <h1 class="mt-3 text-3xl font-black tracking-tight">Masuk ke Sistem</h1>
                <p class="mt-3 text-sm leading-6 text-blue-100">Kelola presensi, monitoring kehadiran, pengajuan izin, dan laporan peserta magang secara realtime.</p>
            </div>
        </div>

        <div class="px-8 py-8">
            <x-auth-session-status class="mb-5" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="text-sm font-bold text-slate-700">Email atau NIM</label>
                    <input id="email" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100" type="text" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com atau NIM">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3">
                        <label for="password" class="text-sm font-bold text-slate-700">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-blue-700 transition hover:text-indigo-700" href="{{ route('password.request') }}">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <input id="password" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <label for="remember_me" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                    <span>Ingat Saya</span>
                </label>

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-3.5 text-sm font-black text-white shadow-xl shadow-blue-700/20 transition hover:-translate-y-0.5 hover:shadow-2xl hover:shadow-blue-700/25">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-black text-blue-700 hover:text-indigo-700">Daftar sekarang</a>
            </p>
        </div>
    </div>
</x-guest-layout>
