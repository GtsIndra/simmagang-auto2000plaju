<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM Magang - AUTO2000 Plaju</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .hero-surface {
            background:
                radial-gradient(circle at 16% 18%, rgba(96, 165, 250, 0.45), transparent 28%),
                radial-gradient(circle at 72% 20%, rgba(14, 165, 233, 0.32), transparent 28%),
                linear-gradient(115deg, #07194f 0%, #0b2fa0 48%, #0f65d8 100%);
        }

        .enterprise-grid {
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 42px 42px;
        }

        .float-soft {
            animation: floatSoft 6s ease-in-out infinite;
        }

        .float-soft-delay {
            animation: floatSoft 7s ease-in-out infinite;
            animation-delay: -2s;
        }

        @keyframes floatSoft {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-14px); }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
@php
    $loginUrl = Route::has('login') ? route('login') : url('/login');
    $registerUrl = Route::has('register') ? route('register') : url('/register');

    $features = [
        ['title' => 'Presensi Digital', 'body' => 'Presensi masuk dan pulang dengan validasi GPS dan foto secara realtime.', 'tone' => 'from-blue-500 to-indigo-500'],
        ['title' => 'Monitoring Kehadiran', 'body' => 'Monitoring kehadiran peserta magang secara realtime dengan validasi data.', 'tone' => 'from-emerald-400 to-teal-500'],
        ['title' => 'Izin & Sakit', 'body' => 'Pengajuan izin dan sakit secara online dengan proses admin yang cepat.', 'tone' => 'from-violet-400 to-indigo-500'],
        ['title' => 'Dashboard Peserta', 'body' => 'Lihat riwayat presensi, statistik kehadiran, dan rekap pribadi.', 'tone' => 'from-orange-400 to-amber-500'],
        ['title' => 'Dashboard Admin', 'body' => 'Kelola peserta, monitoring kehadiran, dan laporan otomatis.', 'tone' => 'from-sky-500 to-blue-600'],
        ['title' => 'Export Laporan', 'body' => 'Ekspor laporan harian, mingguan, bulanan dalam format Excel.', 'tone' => 'from-teal-400 to-emerald-500'],
    ];

    $flows = [
        ['title' => 'Daftar Akun', 'body' => 'Buat akun untuk mengakses sistem.'],
        ['title' => 'Login Sistem', 'body' => 'Login menggunakan akun terdaftar.'],
        ['title' => 'Ambil Lokasi GPS', 'body' => 'Sistem mengambil lokasi untuk validasi.'],
        ['title' => 'Upload Foto', 'body' => 'Upload foto untuk verifikasi kehadiran.'],
        ['title' => 'Presensi Masuk', 'body' => 'Presensi masuk berhasil dicatat.'],
        ['title' => 'Presensi Pulang', 'body' => 'Presensi pulang berhasil dicatat.'],
        ['title' => 'Laporan Otomatis', 'body' => 'Data direkap menjadi laporan otomatis.'],
    ];

    $advantages = [
        'Presensi Realtime',
        'Validasi GPS Akurat',
        'Validasi Foto Kehadiran',
        'Rekap & Laporan Otomatis',
        'Export ke Excel',
        'Data Aman & Terlindungi',
        'Mudah Digunakan',
        'Mobile Friendly',
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 shadow-sm shadow-slate-900/5 backdrop-blur-xl">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        <a href="#home" class="flex items-center gap-3">
            <img src="{{ asset('favicon/logo.png') }}" alt="Logo SIM Magang" class="h-12 w-12 rounded-2xl object-cover shadow-lg shadow-blue-700/20">
            <span>
                <span class="block text-xl font-black leading-5 tracking-tight text-slate-950">SIM Magang</span>
                <span class="block text-sm font-extrabold tracking-tight text-blue-700">AUTO<span class="text-red-600">2000</span> Plaju</span>
            </span>
        </a>

        <div class="hidden items-center gap-10 text-sm font-semibold text-slate-700 lg:flex">
            <a href="#home" class="text-blue-700 transition hover:text-indigo-700">Beranda</a>
            <a href="#fitur" class="transition hover:text-blue-700">Fitur</a>
            <a href="#tentang" class="transition hover:text-blue-700">Tentang</a>
            <a href="#panduan" class="transition hover:text-blue-700">Panduan</a>
            <a href="#kontak" class="transition hover:text-blue-700">Kontak</a>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ $loginUrl }}" class="rounded-xl border border-blue-600/40 bg-white px-4 py-2 text-sm font-bold text-blue-700 transition hover:-translate-y-0.5 hover:border-blue-600 hover:shadow-lg hover:shadow-blue-600/10 sm:px-6">
                Masuk
            </a>
            <a href="{{ $registerUrl }}" class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-blue-700/25 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-700/30 sm:px-6">
                Daftar
            </a>
        </div>
    </nav>
</header>

<main id="home" class="overflow-hidden">
    <section class="hero-surface enterprise-grid relative text-white">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-950/80 via-blue-900/30 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 h-28 bg-gradient-to-t from-slate-50 to-transparent"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 pb-20 pt-14 sm:px-6 lg:grid-cols-[1fr_0.95fr] lg:px-8 lg:pb-24 lg:pt-20">
            <div class="max-w-3xl">
                <div class="inline-flex rounded-full border border-cyan-300/70 bg-blue-950/40 px-4 py-2 text-xs font-black uppercase tracking-[0.18em] text-cyan-100 shadow-lg shadow-cyan-500/10 backdrop-blur">
                    Digital Internship Management System
                </div>

                <h1 class="mt-7 text-4xl font-black leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Sistem Informasi Presensi
                    <span class="block">Peserta Magang</span>
                    <span class="block"><span class="text-red-500">AUTO2000</span> Plaju</span>
                </h1>

                <p class="mt-6 max-w-2xl text-base leading-8 text-blue-50 sm:text-lg">
                    Platform digital untuk presensi, monitoring kehadiran, pengajuan izin, dan pelaporan peserta magang secara realtime.
                </p>

                <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                    <a href="{{ $registerUrl }}" class="inline-flex items-center justify-center gap-3 rounded-xl bg-blue-500 px-7 py-4 text-sm font-black text-white shadow-2xl shadow-blue-950/30 transition hover:-translate-y-1 hover:bg-blue-400">
                        Mulai Sekarang
                        <span aria-hidden="true">-&gt;</span>
                    </a>
                    <a href="{{ $loginUrl }}" class="inline-flex items-center justify-center gap-3 rounded-xl border border-white/50 bg-white/10 px-7 py-4 text-sm font-black text-white shadow-xl shadow-blue-950/20 backdrop-blur transition hover:-translate-y-1 hover:bg-white/20">
                        Masuk Sistem
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl bg-white p-4 text-slate-950 shadow-xl shadow-blue-950/20">
                        <div class="text-2xl font-black">5+</div>
                        <div class="mt-1 text-xs font-semibold text-slate-600">Peserta Magang</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 text-slate-950 shadow-xl shadow-blue-950/20">
                        <div class="text-2xl font-black">99%</div>
                        <div class="mt-1 text-xs font-semibold text-slate-600">Akurasi Data</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 text-slate-950 shadow-xl shadow-blue-950/20">
                        <div class="text-2xl font-black">24/7</div>
                        <div class="mt-1 text-xs font-semibold text-slate-600">Monitoring</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 text-slate-950 shadow-xl shadow-blue-950/20">
                        <div class="text-2xl font-black">Realtime</div>
                        <div class="mt-1 text-xs font-semibold text-slate-600">Reporting</div>
                    </div>
                </div>
            </div>

            <div class="relative mx-auto min-h-[520px] w-full max-w-[620px] lg:mx-0">
                <div class="absolute inset-x-4 bottom-10 h-80 rounded-[2.5rem] border border-white/20 bg-white/10 shadow-2xl shadow-blue-950/40 backdrop-blur-md"></div>
                <div class="absolute inset-x-10 bottom-0 h-20 rounded-[100%] border border-cyan-300/40 bg-cyan-400/20 shadow-[0_0_70px_rgba(34,211,238,0.75)]"></div>

                <div class="absolute bottom-28 left-4 right-4 h-56 overflow-hidden rounded-[2rem] border border-white/15 bg-gradient-to-br from-white/25 to-white/5 p-5 shadow-2xl backdrop-blur">
                    <div class="flex items-end gap-3">
                        <div class="h-24 flex-1 rounded-t-2xl bg-white/30"></div>
                        <div class="h-36 flex-1 rounded-t-2xl bg-white/25"></div>
                        <div class="h-44 flex-1 rounded-t-2xl bg-white/20"></div>
                        <div class="h-28 flex-1 rounded-t-2xl bg-white/25"></div>
                        <div class="h-48 flex-1 rounded-t-2xl bg-white/30"></div>
                    </div>
                    <div class="absolute right-7 top-7 text-3xl font-black italic tracking-tight text-white drop-shadow">AUTO<span class="text-red-500">2000</span></div>
                    <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-blue-950/45 to-transparent"></div>
                </div>

                <div class="absolute bottom-10 right-16 h-[410px] w-48 rounded-[2rem] border border-white/40 bg-slate-100 shadow-2xl shadow-blue-950/40">
                    <div class="mx-auto mt-4 h-3 w-16 rounded-full bg-slate-300"></div>
                    <div class="mx-4 mt-5 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 p-4 text-white">
                        <div class="text-xs font-bold text-blue-100">Presensi Hari Ini</div>
                        <div class="mt-3 text-3xl font-black">92%</div>
                        <div class="mt-2 h-2 rounded-full bg-white/20">
                            <div class="h-2 w-11/12 rounded-full bg-emerald-300"></div>
                        </div>
                    </div>
                    <div class="mx-4 mt-4 space-y-3">
                        <div class="rounded-xl bg-white p-3 shadow-sm">
                            <div class="h-2 w-20 rounded bg-slate-200"></div>
                            <div class="mt-3 h-2 w-28 rounded bg-blue-200"></div>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="rounded-xl bg-white p-2 text-center shadow-sm">
                                <div class="text-lg font-black text-slate-900">24</div>
                                <div class="text-[10px] text-slate-500">Total</div>
                            </div>
                            <div class="rounded-xl bg-white p-2 text-center shadow-sm">
                                <div class="text-lg font-black text-emerald-600">22</div>
                                <div class="text-[10px] text-slate-500">Hadir</div>
                            </div>
                            <div class="rounded-xl bg-white p-2 text-center shadow-sm">
                                <div class="text-lg font-black text-red-500">2</div>
                                <div class="text-[10px] text-slate-500">Izin</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="float-soft absolute left-10 top-16 rounded-2xl border border-white/30 bg-white/25 p-4 text-white shadow-2xl shadow-blue-950/30 backdrop-blur-xl">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-400 text-lg font-black">P</div>
                        <div>
                            <div class="text-xs font-black">Lokasi Valid</div>
                            <div class="text-[10px] text-blue-100">AUTO2000 Plaju</div>
                        </div>
                    </div>
                    <div class="mt-3 h-14 w-36 rounded-xl bg-white/35"></div>
                </div>

                <div class="float-soft-delay absolute bottom-44 left-0 rounded-2xl border border-white/30 bg-white/25 p-4 text-white shadow-2xl shadow-blue-950/30 backdrop-blur-xl">
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-cyan-200 to-blue-500 ring-4 ring-white/25"></div>
                        <div>
                            <div class="text-xs font-black">Verifikasi Wajah</div>
                            <div class="text-[10px] font-bold text-emerald-200">Terverifikasi</div>
                        </div>
                    </div>
                </div>

                <div class="float-soft absolute right-0 top-24 rounded-2xl border border-white/30 bg-white/90 p-4 text-slate-950 shadow-2xl shadow-blue-950/30">
                    <div class="text-xs font-black">Dashboard</div>
                    <div class="mt-3 flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full border-[8px] border-emerald-300 text-sm font-black">92%</div>
                        <div class="space-y-2">
                            <div class="h-2 w-20 rounded bg-slate-200"></div>
                            <div class="h-2 w-16 rounded bg-blue-200"></div>
                            <div class="h-2 w-24 rounded bg-indigo-200"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="relative z-10 -mt-12 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl rounded-3xl border border-slate-200 bg-white px-6 py-7 text-center shadow-2xl shadow-slate-900/10">
            <p class="text-[11px] font-black uppercase tracking-[0.28em] text-slate-400">Dipercaya Oleh</p>
            <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-5">

                <div class="h-32 flex items-center justify-center rounded-2xl border border-slate-100 bg-white shadow-sm hover:shadow-md transition">
                    <img src="{{ asset('foto/toyota.png') }}"
                        alt="Logo Toyota"
                        class="max-w-[180px] max-h-[70px] object-contain">
                </div>

                <div class="h-32 flex items-center justify-center rounded-2xl border border-slate-100 bg-white shadow-sm hover:shadow-md transition">
                    <img src="{{ asset('foto/auto2000.png') }}"
                        alt="Logo Auto2000"
                        class="max-w-[180px] max-h-[70px] object-contain">
                </div>

                <div class="h-32 flex items-center justify-center rounded-2xl border border-slate-100 bg-white shadow-sm hover:shadow-md transition">
                    <img src="{{ asset('foto/ubd.png') }}"
                        alt="Logo UBD"
                        class="max-w-[180px] max-h-[70px] object-contain">
                </div>

                <div class="h-32 flex items-center justify-center rounded-2xl border border-slate-100 bg-white shadow-sm hover:shadow-md transition">
                    <img src="{{ asset('foto/berdampak.png') }}"
                        alt="Logo Berdampak"
                        class="max-w-[180px] max-h-[70px] object-contain">
                </div>

            </div>
            <p class="mx-auto mt-6 max-w-2xl text-sm font-medium leading-7 text-slate-600">
                Mendukung digitalisasi presensi peserta magang secara akurat, realtime, dan terintegrasi.
            </p>
        </div>
    </section>

    <section id="fitur" class="px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="text-center">
                <h2 class="text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Fitur Unggulan Sistem</h2>
                <div class="mx-auto mt-4 h-1 w-12 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600"></div>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
                @foreach ($features as $feature)
                    <article class="group rounded-3xl border border-slate-200 bg-white p-6 text-center shadow-xl shadow-slate-900/5 transition duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-blue-900/10">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl bg-gradient-to-br {{ $feature['tone'] }} text-white shadow-lg shadow-blue-900/15">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M7 8.5h10M7 12h10M7 15.5h6M6.5 3.75h11a2 2 0 0 1 2 2v12.5a2 2 0 0 1-2 2h-11a2 2 0 0 1-2-2V5.75a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="mt-5 text-base font-black text-slate-950">{{ $feature['title'] }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $feature['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="panduan" class="px-4 pb-14 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="text-center">
                <h2 class="text-3xl font-black tracking-tight text-slate-950">Alur Penggunaan Sistem</h2>
                <div class="mx-auto mt-4 h-1 w-12 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600"></div>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-4 lg:grid-cols-7">
                @foreach ($flows as $index => $flow)
                    <div class="relative text-center">
                        @if (!$loop->last)
                            <div class="absolute left-[64%] top-8 hidden h-px w-[72%] bg-blue-500 md:block"></div>
                        @endif
                        <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-xl font-black text-blue-700 shadow-lg shadow-blue-800/10">
                            {{ $index + 1 }}
                        </div>
                        <h3 class="mt-4 text-sm font-black text-slate-950">{{ $flow['title'] }}</h3>
                        <p class="mt-2 text-xs leading-5 text-slate-600">{{ $flow['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-4 pb-16 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl items-center gap-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl shadow-slate-900/8 md:grid-cols-[0.9fr_1.1fr] lg:p-10">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-50 via-white to-indigo-50 p-8">
                <div class="absolute inset-0 enterprise-grid opacity-40"></div>
                <div class="relative">
                    <h3 class="max-w-xs text-xl font-black text-slate-950">Keamanan Data Terjamin</h3>
                    <p class="mt-3 max-w-xs text-sm leading-6 text-slate-600">Data peserta aman dengan sistem digital modern dan proses validasi berlapis.</p>
                    <div class="mx-auto mt-8 flex h-44 w-44 items-center justify-center rounded-full bg-blue-600/10 shadow-[0_0_60px_rgba(37,99,235,0.35)]">
                        <div class="flex h-32 w-28 items-center justify-center rounded-t-[3rem] rounded-b-3xl border-4 border-blue-500 bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-2xl shadow-blue-700/30">
                            <svg class="h-14 w-14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M7 10V8a5 5 0 0 1 10 0v2M6.5 10h11A1.5 1.5 0 0 1 19 11.5v7a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 18.5v-7A1.5 1.5 0 0 1 6.5 10Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-3xl font-black tracking-tight text-slate-950">Mengapa Memilih SIM Magang?</h2>
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    @foreach ($advantages as $advantage)
                        <div class="flex items-center gap-3 text-sm font-bold text-slate-800">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.32a1 1 0 0 1-1.42.002L3.29 9.236a1 1 0 1 1 1.42-1.41l4.04 4.07 6.54-6.6a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                            {{ $advantage }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 pb-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 p-8 text-white shadow-2xl shadow-indigo-900/25 lg:p-10">
            <div class="grid items-center gap-8 lg:grid-cols-[1fr_auto]">
                <div>
                    <h2 class="text-3xl font-black tracking-tight sm:text-4xl">Siap Menggunakan SIM Magang?</h2>
                    <p class="mt-3 max-w-2xl text-blue-50">Kelola presensi peserta magang lebih mudah, cepat, dan profesional.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $loginUrl }}" class="inline-flex items-center justify-center rounded-xl bg-white px-7 py-4 text-sm font-black text-blue-700 shadow-xl shadow-blue-950/20 transition hover:-translate-y-1">
                        Masuk Sekarang
                    </a>
                    <a href="{{ $registerUrl }}" class="inline-flex items-center justify-center rounded-xl border border-white/50 bg-white/10 px-7 py-4 text-sm font-black text-white backdrop-blur transition hover:-translate-y-1 hover:bg-white/20">
                        Daftar Akun
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer id="kontak" class="bg-[#061b32] text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-10 sm:px-6 md:grid-cols-2 lg:grid-cols-5 lg:px-8">
        <div class="lg:col-span-2">
            <div class="flex items-center gap-3">
                <img src="{{ asset('favicon/logo.png') }}" alt="Logo SIM Magang" class="h-12 w-12 rounded-2xl object-cover">
                <div>
                    <div class="text-xl font-black">SIM Magang</div>
                    <div class="text-sm font-black text-red-400">AUTO2000 Plaju</div>
                </div>
            </div>
            <p class="mt-5 max-w-sm text-sm leading-7 text-slate-300">
                Sistem Informasi Presensi Peserta Magang berbasis web untuk monitoring kehadiran secara realtime dan akurat.
            </p>
        </div>

        <div>
            <h3 class="font-black">Navigasi</h3>
            <div class="mt-4 space-y-3 text-sm text-slate-300">
                <a href="#home" class="block hover:text-white">Beranda</a>
                <a href="#fitur" class="block hover:text-white">Fitur</a>
                <a href="#tentang" class="block hover:text-white">Tentang</a>
                <a href="#panduan" class="block hover:text-white">Panduan</a>
                <a href="#kontak" class="block hover:text-white">Kontak</a>
            </div>
        </div>

        <div>
            <h3 class="font-black">Fitur</h3>
            <div class="mt-4 space-y-3 text-sm text-slate-300">
                <p>Presensi Digital</p>
                <p>Dashboard Peserta</p>
                <p>Dashboard Admin</p>
                <p>Izin & Sakit</p>
                <p>Export Laporan</p>
            </div>
        </div>

        <div>
            <h3 class="font-black">Kontak</h3>
            <div class="mt-4 space-y-3 text-sm leading-6 text-slate-300">
                <p>Toyota AUTO2000 Plaju</p>
                <p>Universitas Bina Darma</p>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-5 text-center text-sm text-slate-400 sm:px-6 lg:px-8">
            (c) 2026 SIM Magang AUTO2000 Plaju. All rights reserved.
        </div>
    </div>
</footer>
</body>
</html>
