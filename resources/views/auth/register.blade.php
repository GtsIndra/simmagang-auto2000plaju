<x-guest-layout>
    @php
        $features = [
            'Presensi Realtime',
            'Validasi GPS',
            'Upload Foto Kehadiran',
            'Pengajuan Izin & Sakit',
            'Rekap Otomatis',
            'Export Excel',
        ];

        $stats = [
            ['value' => '150+', 'label' => 'Peserta Magang'],
            ['value' => '99%', 'label' => 'Akurasi Data'],
            ['value' => '24/7', 'label' => 'Monitoring'],
            ['value' => '100%', 'label' => 'Digital'],
        ];
    @endphp

    <div class="mx-auto max-w-6xl overflow-hidden rounded-[2rem] border border-white/70 bg-white/90 shadow-2xl shadow-blue-900/10 backdrop-blur">
        <div class="grid lg:grid-cols-[0.95fr_1.05fr]">
            <section class="relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900 p-8 text-white sm:p-10">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_15%,rgba(125,211,252,0.34),transparent_30%),radial-gradient(circle_at_80%_75%,rgba(129,140,248,0.3),transparent_30%)]"></div>
                <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.08)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.08)_1px,transparent_1px)] bg-[size:42px_42px] opacity-50"></div>

                <div class="relative">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                        <img src="{{ asset('favicon/logo.png') }}" alt="Logo SIM Magang" class="h-14 w-14 rounded-2xl object-cover shadow-lg shadow-blue-950/30">
                        <span>
                            <span class="block text-2xl font-black leading-6">SIM Magang</span>
                            <span class="block text-sm font-extrabold text-blue-100">AUTO<span class="text-red-300">2000</span> Plaju</span>
                        </span>
                    </a>

                    <div class="mt-10">
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-cyan-200">Web Based Attendance System</p>
                        <h1 class="mt-4 text-4xl font-black leading-tight tracking-tight">SIM Magang AUTO2000 Plaju</h1>
                        <p class="mt-4 text-lg font-semibold text-blue-100">Sistem Informasi Presensi Peserta Magang Berbasis Web</p>
                        <p class="mt-5 max-w-xl text-sm leading-7 text-blue-100">
                            Platform digital untuk mengelola presensi, monitoring kehadiran, pengajuan izin, dan pelaporan peserta magang secara realtime.
                        </p>
                    </div>

                    <div class="mt-8 grid gap-3 sm:grid-cols-2">
                        @foreach ($features as $feature)
                            <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm font-semibold text-white backdrop-blur">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-400 text-blue-950">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.32a1 1 0 0 1-1.42.002L3.29 9.236a1 1 0 1 1 1.42-1.41l4.04 4.07 6.54-6.6a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                {{ $feature }}
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 rounded-[2rem] border border-white/20 bg-white/10 p-5 shadow-2xl shadow-blue-950/20 backdrop-blur">
                        <div class="relative h-64 overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-white/20 to-white/5 p-5">
                            <div class="absolute bottom-5 left-5 right-5 h-24 rounded-[100%] border border-cyan-300/40 bg-cyan-300/15 shadow-[0_0_55px_rgba(34,211,238,0.55)]"></div>
                            <div class="absolute left-6 top-6 rounded-2xl border border-white/25 bg-white/20 p-4 shadow-xl backdrop-blur">
                                <p class="text-xs font-black">GPS Tracking</p>
                                <div class="mt-3 h-12 w-32 rounded-xl bg-white/25"></div>
                            </div>
                            <div class="absolute right-6 top-8 w-36 rounded-2xl bg-white p-4 text-slate-900 shadow-2xl">
                                <p class="text-xs font-black">Dashboard</p>
                                <div class="mt-3 flex h-16 w-16 items-center justify-center rounded-full border-[7px] border-emerald-300 text-xs font-black">99%</div>
                            </div>
                            <div class="absolute bottom-10 left-1/2 h-40 w-24 -translate-x-1/2 rounded-[1.6rem] border border-white/40 bg-slate-100 p-3 shadow-2xl">
                                <div class="mx-auto h-2 w-10 rounded-full bg-slate-300"></div>
                                <div class="mt-4 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 p-3 text-white">
                                    <p class="text-[10px] font-bold">Attendance</p>
                                    <p class="mt-2 text-xl font-black">Check In</p>
                                </div>
                                <div class="mt-3 space-y-2">
                                    <div class="h-2 rounded bg-slate-200"></div>
                                    <div class="h-2 w-2/3 rounded bg-blue-200"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($stats as $stat)
                            <div class="rounded-2xl border border-white/15 bg-white/10 p-4 text-center backdrop-blur">
                                <p class="text-2xl font-black">{{ $stat['value'] }}</p>
                                <p class="mt-1 text-xs font-semibold text-blue-100">{{ $stat['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="bg-white p-6 sm:p-8 lg:p-10">
                <div class="mx-auto max-w-2xl">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-600">Pendaftaran Peserta</p>
                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950">Daftar Akun</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-500">Lengkapi data berikut untuk membuat akun peserta magang.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-7" id="registerForm" novalidate>
                        @csrf

                        <div>
                            <h3 class="text-sm font-black uppercase tracking-[0.18em] text-slate-500">Informasi Akun</h3>
                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="name" class="text-sm font-bold text-slate-700">Nama Lengkap <span class="text-rose-600">*</span></label>
                                    <input id="name" data-required class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap peserta">
                                    <p class="mt-2 hidden text-xs font-semibold text-rose-600" data-error-for="name">Nama lengkap wajib diisi.</p>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <div>
                                    <label for="nim" class="text-sm font-bold text-slate-700">NIM / NISN <span class="text-rose-600">*</span></label>
                                    <input id="nim" data-required class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100" type="text" name="nim" value="{{ old('nim') }}" required autocomplete="off" placeholder="Masukkan NIM atau NISN">
                                    <p class="mt-2 hidden text-xs font-semibold text-rose-600" data-error-for="nim">NIM / NISN wajib diisi.</p>
                                    <x-input-error :messages="$errors->get('nim')" class="mt-2" />
                                </div>

                                <div>
                                    <label for="email" class="text-sm font-bold text-slate-700">Email <span class="text-rose-600">*</span></label>
                                    <input id="email" data-required data-email class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com">
                                    <p class="mt-2 hidden text-xs font-semibold text-rose-600" data-error-for="email">Email wajib valid.</p>
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <div>
                                    <label for="password" class="text-sm font-bold text-slate-700">Password <span class="text-rose-600">*</span></label>
                                    <div class="relative mt-2">
                                        <input id="password" data-required data-password class="block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 pr-20 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                                        <button type="button" data-toggle-password="password" class="absolute inset-y-0 right-3 text-xs font-black text-blue-700">Lihat</button>
                                    </div>
                                    <p class="mt-2 hidden text-xs font-semibold text-rose-600" data-error-for="password">Password minimal 8 karakter.</p>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>

                                <div>
                                    <label for="password_confirmation" class="text-sm font-bold text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label>
                                    <div class="relative mt-2">
                                        <input id="password_confirmation" data-required data-confirm-password class="block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 pr-20 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
                                        <button type="button" data-toggle-password="password_confirmation" class="absolute inset-y-0 right-3 text-xs font-black text-blue-700">Lihat</button>
                                    </div>
                                    <p class="mt-2 hidden text-xs font-semibold text-rose-600" data-error-for="password_confirmation">Konfirmasi password harus sama.</p>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-black text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                                Sudah memiliki akun? Masuk
                            </a>
                            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-3 text-sm font-black text-white shadow-xl shadow-blue-700/20 transition hover:-translate-y-0.5 hover:shadow-2xl hover:shadow-blue-700/25">
                                Daftar Akun
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('registerForm');
            const fields = form ? form.querySelectorAll('[data-required]') : [];

            function setFieldState(field, valid) {
                const error = document.querySelector(`[data-error-for="${field.id}"]`);
                field.classList.toggle('border-rose-300', !valid);
                field.classList.toggle('focus:ring-rose-100', !valid);
                if (error) {
                    error.classList.toggle('hidden', valid);
                }
            }

            function validateField(field) {
                let valid = true;
                const value = field.type === 'checkbox' ? field.checked : field.value.trim();

                if (!value) {
                    valid = false;
                }

                if (valid && field.hasAttribute('data-email')) {
                    valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim());
                }

                if (valid && field.hasAttribute('data-password')) {
                    valid = field.value.length >= 8;
                }

                if (valid && field.hasAttribute('data-confirm-password')) {
                    valid = field.value === document.getElementById('password').value;
                }

                setFieldState(field, valid);
                return valid;
            }

            fields.forEach(function (field) {
                field.addEventListener('input', function () {
                    validateField(field);
                    if (field.id === 'password') {
                        const confirmation = document.getElementById('password_confirmation');
                        if (confirmation && confirmation.value) {
                            validateField(confirmation);
                        }
                    }
                });
                field.addEventListener('change', function () {
                    validateField(field);
                });
                field.addEventListener('blur', function () {
                    validateField(field);
                });
            });

            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const input = document.getElementById(button.dataset.togglePassword);
                    if (!input) return;

                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    button.textContent = isPassword ? 'Sembunyi' : 'Lihat';
                });
            });

            if (form) {
                form.addEventListener('submit', function (event) {
                    const valid = Array.from(fields).every(validateField);
                    if (!valid) {
                        event.preventDefault();
                    }
                });
            }
        });
    </script>
</x-guest-layout>
