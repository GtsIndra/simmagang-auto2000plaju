<x-app-layout>
    <div class="min-h-screen bg-gray-100 p-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-8 rounded-3xl shadow-xl">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-4xl font-bold">⚙️ Pengaturan Presensi</h1>
                        <p class="mt-2 text-blue-100 max-w-2xl">Kelola aturan presensi yang menentukan proses check-in dan check-out peserta.</p>
                    </div>
                    <div class="rounded-3xl bg-white/10 px-5 py-3 text-sm font-semibold text-white shadow-sm">
                        Ubah batas waktu, jadwal kerja, status sistem, dan pengumuman.
                    </div>
                </div>
            </div>

            @if(session('success') || session('error'))
                <div class="rounded-3xl border px-5 py-4 text-sm shadow-sm {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    {{ session('success') ?? session('error') }}
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-3 mb-8">
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Jam Masuk</p>
                    <p class="mt-4 text-2xl font-bold text-slate-900">{{ $setting->check_in_time ?? '08:00' }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Jam Pulang</p>
                    <p class="mt-4 text-2xl font-bold text-blue-700">{{ $setting->check_out_time ?? '17:00' }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Batas Terlambat</p>
                    <p class="mt-4 text-2xl font-bold text-emerald-700">{{ $setting->late_limit ?? '08:05' }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Maksimal Check In</p>
                    <p class="mt-4 text-2xl font-bold text-purple-700">{{ $setting->max_check_in ? substr($setting->max_check_in, 0, 5) : 'Tidak Digunakan' }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Maksimal Check Out</p>
                    <p class="mt-4 text-2xl font-bold text-indigo-700">{{ $setting->max_check_out ? substr($setting->max_check_out, 0, 5) : 'Tidak Digunakan' }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Status Sistem</p>
                    <p class="mt-4 text-2xl font-bold {{ ($setting->attendance_status ?? 'Aktif') === 'Aktif' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $setting->attendance_status ?? 'Aktif' }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Validasi Foto</p>
                    <p class="mt-4 text-2xl font-bold {{ ($setting->photo_validation_enabled ?? true) ? 'text-emerald-700' : 'text-rose-700' }}">{{ ($setting->photo_validation_enabled ?? true) ? 'Aktif' : 'Nonaktif' }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-lg border border-slate-100">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Kalender Libur</p>
                    <p class="mt-4 text-2xl font-bold text-slate-900">Kelola tanggal libur</p>
                    <div class="mt-4">
                        <a href="{{ route('admin.holidays.index') }}" class="inline-flex items-center gap-2 rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Buka Kalender Libur</a>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-8 shadow-xl border border-slate-200">
                <h2 class="text-2xl font-semibold text-slate-900">Form Pengaturan Presensi</h2>
                <p class="mt-2 text-slate-500">Atur semua parameter presensi agar proses check-in dan check-out berjalan sesuai kebijakan.</p>

                <form action="{{ route('admin.settings.update') }}" method="POST" class="mt-8 grid gap-6 lg:grid-cols-2">
                    @csrf

                    <div class="space-y-2">
                        <label for="check_in_time" class="text-sm font-semibold text-slate-700">Jam Masuk</label>
                        <input id="check_in_time" name="check_in_time" type="time" value="{{ old('check_in_time', $setting->check_in_time ?? '08:00') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                        @error('check_in_time')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="space-y-2">
                        <label for="check_out_time" class="text-sm font-semibold text-slate-700">Jam Pulang</label>
                        <input id="check_out_time" name="check_out_time" type="time" value="{{ old('check_out_time', $setting->check_out_time ?? '17:00') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                        @error('check_out_time')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="space-y-2">
                        <label for="late_limit" class="text-sm font-semibold text-slate-700">Batas Terlambat</label>
                        <input id="late_limit" name="late_limit" type="time" value="{{ old('late_limit', $setting->late_limit ?? '08:05') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                        @error('late_limit')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="max_check_in" class="text-sm font-semibold text-slate-700">Maksimal Check In</label>
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                                <input id="enable_max_check_in" name="enable_max_check_in" type="checkbox" class="h-4 w-4 cursor-pointer" {{ (old('enable_max_check_in') || $setting->max_check_in) ? 'checked' : '' }} />
                                <span>Aktifkan Batas Maksimal Check In</span>
                            </label>
                        </div>
                        <div class="relative">
                            <input id="max_check_in" name="max_check_in" type="time" value="{{ old('max_check_in', $setting->max_check_in ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all disabled:opacity-50 disabled:bg-slate-100 disabled:cursor-not-allowed" {{ !((old('enable_max_check_in') || $setting->max_check_in)) ? 'disabled' : '' }} />
                            <p id="max_check_in_helper" class="text-xs text-slate-500 mt-2 flex items-center gap-1 {{ (old('enable_max_check_in') || $setting->max_check_in) ? 'hidden' : '' }}">
                                <svg id="max_check_in_lock" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.9l6 2.64v3.42c0 4.05-2.84 7.76-6 8.81-3.16-1.05-6-4.76-6-8.81V6.54l6-2.64zm3.5 9.1H8.5v2h7v-2zm0-3H8.5v2h7v-2z"/></svg>
                                <span id="max_check_in_text">Batas tidak digunakan</span>
                            </p>
                        </div>
                        @error('max_check_in')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="max_check_out" class="text-sm font-semibold text-slate-700">Maksimal Check Out</label>
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                                <input id="enable_max_check_out" name="enable_max_check_out" type="checkbox" class="h-4 w-4 cursor-pointer" {{ (old('enable_max_check_out') || $setting->max_check_out) ? 'checked' : '' }} />
                                <span>Aktifkan Batas Maksimal Check Out</span>
                            </label>
                        </div>
                        <div class="relative">
                            <input id="max_check_out" name="max_check_out" type="time" value="{{ old('max_check_out', $setting->max_check_out ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all disabled:opacity-50 disabled:bg-slate-100 disabled:cursor-not-allowed" {{ !((old('enable_max_check_out') || $setting->max_check_out)) ? 'disabled' : '' }} />
                            <p id="max_check_out_helper" class="text-xs text-slate-500 mt-2 flex items-center gap-1 {{ (old('enable_max_check_out') || $setting->max_check_out) ? 'hidden' : '' }}">
                                <svg id="max_check_out_lock" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.9l6 2.64v3.42c0 4.05-2.84 7.76-6 8.81-3.16-1.05-6-4.76-6-8.81V6.54l6-2.64zm3.5 9.1H8.5v2h7v-2zm0-3H8.5v2h7v-2z"/></svg>
                                <span id="max_check_out_text">Batas tidak digunakan</span>
                            </p>
                        </div>
                        @error('max_check_out')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="gps_validation_enabled" class="text-sm font-semibold text-slate-700">Validasi Lokasi GPS</label>
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                                <input id="gps_validation_enabled" name="gps_validation_enabled" type="checkbox" value="1" class="h-4 w-4 cursor-pointer" {{ old('gps_validation_enabled', $setting->gps_validation_enabled ?? false) ? 'checked' : '' }} />
                                <span>Aktifkan Validasi Lokasi GPS</span>
                            </label>
                        </div>
                        <div class="space-y-4">
                            <div class="grid gap-4 lg:grid-cols-3">
                                <div class="space-y-2">
                                    <label for="office_latitude" class="text-sm font-semibold text-slate-700">Latitude Kantor</label>
                                    <div class="relative">
                                        <input id="office_latitude" name="office_latitude" type="text" value="{{ old('office_latitude', $setting->office_latitude ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all disabled:opacity-50 disabled:bg-slate-100 disabled:cursor-not-allowed" placeholder="-2.990000" {{ !(old('gps_validation_enabled', $setting->gps_validation_enabled ?? false)) ? 'disabled' : '' }} />
                                        <p id="office_latitude_helper" class="text-xs text-slate-500 mt-1 flex items-center gap-1 {{ old('gps_validation_enabled', $setting->gps_validation_enabled ?? false) ? 'hidden' : '' }}">
                                            <svg id="office_latitude_lock" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.9l6 2.64v3.42c0 4.05-2.84 7.76-6 8.81-3.16-1.05-6-4.76-6-8.81V6.54l6-2.64zm3.5 9.1H8.5v2h7v-2zm0-3H8.5v2h7v-2z"/></svg>
                                            <span id="office_latitude_text">Tidak digunakan</span>
                                        </p>
                                    </div>
                                    @error('office_latitude')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                                </div>
                                <div class="space-y-2">
                                    <label for="office_longitude" class="text-sm font-semibold text-slate-700">Longitude Kantor</label>
                                    <div class="relative">
                                        <input id="office_longitude" name="office_longitude" type="text" value="{{ old('office_longitude', $setting->office_longitude ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all disabled:opacity-50 disabled:bg-slate-100 disabled:cursor-not-allowed" placeholder="104.780000" {{ !(old('gps_validation_enabled', $setting->gps_validation_enabled ?? false)) ? 'disabled' : '' }} />
                                        <p id="office_longitude_helper" class="text-xs text-slate-500 mt-1 flex items-center gap-1 {{ old('gps_validation_enabled', $setting->gps_validation_enabled ?? false) ? 'hidden' : '' }}">
                                            <svg id="office_longitude_lock" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.9l6 2.64v3.42c0 4.05-2.84 7.76-6 8.81-3.16-1.05-6-4.76-6-8.81V6.54l6-2.64zm3.5 9.1H8.5v2h7v-2zm0-3H8.5v2h7v-2z"/></svg>
                                            <span id="office_longitude_text">Tidak digunakan</span>
                                        </p>
                                    </div>
                                    @error('office_longitude')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                                </div>
                                <div class="space-y-2">
                                    <label for="attendance_radius" class="text-sm font-semibold text-slate-700">Radius Absensi (meter)</label>
                                    <div class="relative">
                                        <input id="attendance_radius" name="attendance_radius" type="number" min="1" value="{{ old('attendance_radius', $setting->attendance_radius ?? '') }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all disabled:opacity-50 disabled:bg-slate-100 disabled:cursor-not-allowed" placeholder="100" {{ !(old('gps_validation_enabled', $setting->gps_validation_enabled ?? false)) ? 'disabled' : '' }} />
                                        <p id="attendance_radius_helper" class="text-xs text-slate-500 mt-1 flex items-center gap-1 {{ old('gps_validation_enabled', $setting->gps_validation_enabled ?? false) ? 'hidden' : '' }}">
                                            <svg id="attendance_radius_lock" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.9l6 2.64v3.42c0 4.05-2.84 7.76-6 8.81-3.16-1.05-6-4.76-6-8.81V6.54l6-2.64zm3.5 9.1H8.5v2h7v-2zm0-3H8.5v2h7v-2z"/></svg>
                                            <span id="attendance_radius_text">Tidak digunakan</span>
                                        </p>
                                    </div>
                                    @error('attendance_radius')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <label for="photo_validation_enabled" class="text-sm font-semibold text-slate-800">Validasi Foto Kehadiran</label>
                                    <p class="mt-2 text-sm leading-6 text-slate-500">Jika aktif, peserta wajib mengupload atau mengambil foto sebelum absen masuk dan pulang.</p>
                                </div>
                                <label for="photo_validation_enabled" class="relative inline-flex cursor-pointer items-center">
                                    <input id="photo_validation_enabled" name="photo_validation_enabled" type="checkbox" value="1" class="peer sr-only" {{ old('photo_validation_enabled', $setting->photo_validation_enabled ?? true) ? 'checked' : '' }} />
                                    <span class="h-8 w-14 rounded-full bg-slate-300 transition after:absolute after:left-1 after:top-1 after:h-6 after:w-6 after:rounded-full after:bg-white after:shadow after:transition peer-checked:bg-blue-600 peer-checked:after:translate-x-6"></span>
                                    <span class="ml-3 text-sm font-semibold text-slate-700">{{ old('photo_validation_enabled', $setting->photo_validation_enabled ?? true) ? 'Aktif' : 'Nonaktif' }}</span>
                                </label>
                            </div>
                            @error('photo_validation_enabled')<p class="mt-3 text-sm text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="work_days" class="text-sm font-semibold text-slate-700">Hari Kerja</label>
                        <select id="work_days" name="work_days" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="Senin-Jumat" {{ old('work_days', $setting->work_days ?? '') === 'Senin-Jumat' ? 'selected' : '' }}>Senin–Jumat</option>
                            <option value="Senin-Sabtu" {{ old('work_days', $setting->work_days ?? '') === 'Senin-Sabtu' ? 'selected' : '' }}>Senin–Sabtu</option>
                        </select>
                        @error('work_days')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="space-y-2">
                        <label for="attendance_status" class="text-sm font-semibold text-slate-700">Status Sistem Presensi</label>
                        <select id="attendance_status" name="attendance_status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="Aktif" {{ old('attendance_status', $setting->attendance_status ?? '') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Maintenance" {{ old('attendance_status', $setting->attendance_status ?? '') === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('attendance_status')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="space-y-2 lg:col-span-2">
                        <label for="announcement" class="text-sm font-semibold text-slate-700">Pesan Pengumuman</label>
                        <textarea id="announcement" name="announcement" rows="4" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('announcement', $setting->announcement ?? '') }}</textarea>
                        @error('announcement')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="lg:col-span-2 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <p class="text-sm text-slate-500">Data ini akan langsung mempengaruhi proses absensi peserta.</p>
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    (function(){
        // Max Check In Toggle
        const enIn = document.getElementById('enable_max_check_in');
        const inInput = document.getElementById('max_check_in');
        const inHelper = document.getElementById('max_check_in_helper');

        function updateMaxCheckInState() {
            if (enIn.checked) {
                inInput.disabled = false;
                inHelper.classList.add('hidden');
            } else {
                inInput.disabled = true;
                inHelper.classList.remove('hidden');
            }
        }

        if (enIn && inInput) {
            enIn.addEventListener('change', updateMaxCheckInState);
            updateMaxCheckInState();
        }

        // Max Check Out Toggle
        const enOut = document.getElementById('enable_max_check_out');
        const outInput = document.getElementById('max_check_out');
        const outHelper = document.getElementById('max_check_out_helper');

        function updateMaxCheckOutState() {
            if (enOut.checked) {
                outInput.disabled = false;
                outHelper.classList.add('hidden');
            } else {
                outInput.disabled = true;
                outHelper.classList.remove('hidden');
            }
        }

        if (enOut && outInput) {
            enOut.addEventListener('change', updateMaxCheckOutState);
            updateMaxCheckOutState();
        }

        // GPS Validation Toggle
        const enGps = document.getElementById('gps_validation_enabled');
        const latInput = document.getElementById('office_latitude');
        const lonInput = document.getElementById('office_longitude');
        const radInput = document.getElementById('attendance_radius');
        
        const latHelper = document.getElementById('office_latitude_helper');
        const lonHelper = document.getElementById('office_longitude_helper');
        const radHelper = document.getElementById('attendance_radius_helper');

        function updateGpsState() {
            if (enGps.checked) {
                latInput.disabled = false;
                lonInput.disabled = false;
                radInput.disabled = false;
                latHelper.classList.add('hidden');
                lonHelper.classList.add('hidden');
                radHelper.classList.add('hidden');
            } else {
                latInput.disabled = true;
                lonInput.disabled = true;
                radInput.disabled = true;
                latHelper.classList.remove('hidden');
                lonHelper.classList.remove('hidden');
                radHelper.classList.remove('hidden');
            }
        }

        if (enGps) {
            enGps.addEventListener('change', updateGpsState);
            updateGpsState();
        }
    })();
</script>
