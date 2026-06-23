<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SIM Magang AUTO2000 Plaju</title>

    <link rel="icon"
          type="image/png"
          href="{{ asset('favicon/logo.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap"
          rel="stylesheet" />

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>
        .rotate-180 {
            transform: rotate(180deg);
        }

        svg.transition-transform {
            transition: transform 0.3s ease-in-out;
        }

        /* Sidebar menu styling */
        .sidebar-label {
            display: block;
        }

        /* Smooth hover transitions for menu items */
        a, button {
            transition: all 0.2s ease-in-out;
        }

        /* Submenu nested list styling */
        #historyMenu {
            border-left: 2px solid #e5e7eb;
        }

        /* Active state smooth animation */
        .bg-blue-600 {
            transition: all 0.3s ease-in-out;
        }
    </style>

</head>

<body class="font-sans antialiased bg-gray-100">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside id="sidebar"
        class="bg-white shadow-xl w-64 transition-all duration-300 flex flex-col border-r">

        {{-- LOGO --}}
        <div class="p-6 border-b">

            <div class="flex items-center gap-3 mb-5">

                <img src="{{ asset('favicon/logo.png') }}"
                    class="w-12 h-12">

                <div id="sidebarText">

                    <h2 class="font-bold text-blue-700 text-lg">
                        SIM Magang
                    </h2>

                    <p class="text-xs text-gray-500">
                        AUTO2000 Plaju
                    </p>

                </div>

            </div>

            {{-- USER CARD --}}
            <div id="userCard"
                class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl p-4 shadow-lg flex items-center gap-4">

                <img src="{{ auth()->user()->profile_photo_path ? asset('storage/' . auth()->user()->profile_photo_path) : asset('favicon/logo.png') }}"
                     class="h-12 w-12 rounded-full object-cover border-2 border-white" alt="Foto Profil" />

                <div>
                    <p class="font-bold text-sm">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs uppercase font-semibold mt-1 opacity-90">
                        {{ auth()->user()->role }}
                    </p>
                </div>

            </div>

        </div>

        {{-- MENU --}}
        <nav class="p-3 flex-1 overflow-y-auto">

            <ul class="space-y-1">

                @if(auth()->user()->role == 'admin')

                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3v18h18" />
                                <path d="M9 17V9" />
                                <path d="M14 17V5" />
                                <path d="M19 17V13" />
                            </svg>
                            <span class="sidebar-label">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.attendance') }}"
                           class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('admin.attendance') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 12l2 2 4-4" />
                                <path d="M21 12.79A9 9 0 1 1 11.21 3" />
                            </svg>
                            <span class="sidebar-label">Data Absensi</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.users') }}"
                           class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('admin.users*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span class="sidebar-label">Data Pengguna</span>
                        </a>
                    </li>

                    <li>
                        @php
                            $reportActive = request()->routeIs('admin.report') || request()->routeIs('admin.user.report');
                        @endphp
                        <button type="button"
                                onclick="toggleSubmenu('reportMenu')"
                                class="w-full flex items-center justify-between gap-3 p-3 rounded-xl transition {{ $reportActive ? 'bg-blue-50 text-blue-700 shadow-sm' : 'text-gray-700 hover:bg-blue-50' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 17v-6" />
                                    <path d="M13 17v-2" />
                                    <path d="M17 17v-4" />
                                    <path d="M21 17v-10" />
                                    <path d="M3 17v-2" />
                                </svg>
                                <span class="sidebar-label">Rekap</span>
                            </span>
                            <span class="sidebar-label">▼</span>
                        </button>
                        <ul id="reportMenu" class="mt-2 space-y-2 ml-10 {{ $reportActive ? '' : 'hidden' }}">
                            <li>
                                <a href="{{ route('admin.report') }}"
                                   class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('admin.report') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50' }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 17v-6" />
                                        <path d="M13 17v-2" />
                                        <path d="M17 17v-4" />
                                    </svg>
                                    <span class="sidebar-label">Rekap Keseluruhan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.user.report') }}"
                                   class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('admin.user.report') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50' }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4z" />
                                        <path d="M6 20c0-2.21 1.79-4 4-4h4c2.21 0 4 1.79 4 4" />
                                    </svg>
                                    <span class="sidebar-label">Rekap Individu</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        @php
                            $settingsActive = request()->routeIs('admin.settings') || request()->routeIs('profile.*');
                        @endphp
                        <button type="button"
                                onclick="toggleSubmenu('settingsMenu')"
                                class="w-full flex items-center justify-between gap-3 p-3 rounded-xl transition {{ $settingsActive ? 'bg-blue-50 text-blue-700 shadow-sm' : 'text-gray-700 hover:bg-blue-50' }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7z" />
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H8a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V8a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                </svg>
                                <span class="sidebar-label">Pengaturan</span>
                            </span>
                            <span class="sidebar-label">▼</span>
                        </button>
                        <ul id="settingsMenu" class="mt-2 space-y-2 ml-10 {{ $settingsActive ? '' : 'hidden' }}">
                            <li>
                                <a href="{{ route('admin.settings') }}"
                                   class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('admin.settings') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50' }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7z" />
                                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H8a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V8a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                    </svg>
                                    <span class="sidebar-label">Pengaturan Presensi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profile.edit') }}"
                                   class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50' }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                    <span class="sidebar-label">Profile</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                @else

                    <li>
                        <a href="{{ route('attendance.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium {{ request()->routeIs('attendance.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                            </svg>
                            <span class="sidebar-label">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('history.attendance.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium {{ request()->routeIs('history.attendance.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zm-5.04-6.71l-2.75 3.54-2.3-2.92c-.3-.38-.94-.42-1.3-.1-.36.31-.4.92-.08 1.3l2.9 3.76c.3.38.94.42 1.3.1l3.58-4.53c.32-.38.26-.99-.12-1.3-.38-.32-.99-.26-1.3.12z"/>
                            </svg>
                            <span class="sidebar-label">Riwayat Absensi</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('participant.rekap.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium {{ request()->routeIs('participant.rekap.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 3h18v4H3V3zm0 7h18v11H3V10z" />
                            </svg>
                            <span class="sidebar-label">Rekap</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                            <span class="sidebar-label">Profil Saya</span>
                        </a>
                    </li>

                @endif

            </ul>

        </nav>

        {{-- FOOTER SIDEBAR --}}
        <div class="p-4 border-t">

            <p class="text-xs text-center text-gray-400">

                SIM Magang v1.0

            </p>

        </div>

    </aside>

    {{-- CONTENT --}}
    <div class="flex-1 flex flex-col">

        {{-- TOPBAR --}}
        <div class="bg-white shadow px-6 py-4 flex justify-between items-center">

            <div class="flex items-center gap-4">

                <button onclick="toggleSidebar()"
                        class="text-2xl font-bold">

                    ☰

                </button>

                <h2 class="font-bold text-lg text-gray-700">

                    @if(request()->routeIs('dashboard'))
                        Dashboard
                    @elseif(request()->routeIs('history.attendance.*'))
                        Riwayat Absensi
                    @elseif(request()->routeIs('attendance.*'))
                        Dashboard
                    @elseif(request()->routeIs('admin.dashboard'))
                        Dashboard Admin
                    @elseif(request()->routeIs('profile.*'))
                        Profile
                    @else
                        SIM Magang
                    @endif

                </h2>

            </div>

            <div class="relative">

                <button
                    onclick="toggleProfileMenu()"
                    class="flex items-center gap-3 font-semibold text-gray-700 hover:text-blue-600">

                    <img src="{{ auth()->user()->profile_photo_path ? asset('storage/' . auth()->user()->profile_photo_path) : asset('favicon/logo.png') }}"
                         class="h-9 w-9 rounded-full object-cover border border-slate-200" alt="Avatar" />

                    <span>{{ auth()->user()->name }}</span>

                    <span>▼</span>

                </button>

                <div id="profileMenu"
                    class="hidden absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-xl border z-50">

                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-3 hover:bg-gray-100">

                        👤 Profile

                    </a>

                    <form method="POST"
                        action="{{ route('logout') }}">

                        @csrf

                        <button
                            class="w-full text-left px-4 py-3 hover:bg-gray-100 text-red-600">

                            🚪 Logout

                        </button>

                    </form>

                </div>

            </div>

        </div>

        {{-- PAGE CONTENT --}}
        <main class="flex-grow">

            @isset($header)

                <div class="bg-white border-b">

                    <div class="max-w-7xl mx-auto py-5 px-6">

                        {{ $header }}

                    </div>

                </div>

            @endisset

            {{ $slot }}

        </main>

        {{-- FOOTER --}}
        <footer class="bg-white border-t">

            <div class="text-center py-5">

                <p class="text-sm font-semibold text-gray-700">

                    SIM Magang AUTO2000 Plaju

                </p>

                <p class="text-xs text-gray-500 mt-1">

                    Universitas Bina Darma • Sistem Informasi

                </p>

                <p class="text-xs text-gray-400 mt-1">

                    © 2026 Indra Wijaya

                </p>

            </div>

        </footer>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

let collapsed = false;

function toggleSidebar() {

    const sidebar =
        document.getElementById('sidebar');

    const labels =
        document.querySelectorAll('.sidebar-label');

    const text =
        document.getElementById('sidebarText');

    const userCard =
        document.getElementById('userCard');

    if(!collapsed) {

        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-20');

        labels.forEach(label => {
            label.style.display = 'none';
        });

        text.style.display = 'none';
        userCard.style.display = 'none';

    }

    else {

        sidebar.classList.remove('w-20');
        sidebar.classList.add('w-64');

        labels.forEach(label => {
            label.style.display = 'inline';
        });

        text.style.display = 'block';
        userCard.style.display = 'block';

    }

    collapsed = !collapsed;

}

function toggleProfileMenu() {

    document
        .getElementById('profileMenu')
        .classList
        .toggle('hidden');

}

function toggleSubmenu(id) {
    const submenu = document.getElementById(id);
    const chevron = document.getElementById(id.replace('Menu', 'Chevron'));
    if (submenu) {
        submenu.classList.toggle('hidden');
        if (chevron) {
            chevron.classList.toggle('rotate-180');
        }
    }
}

</script>

</body>
</html>
