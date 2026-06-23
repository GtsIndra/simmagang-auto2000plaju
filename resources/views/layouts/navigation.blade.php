<nav x-data="{ open: false }" class="bg-white shadow-md border-b">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            {{-- LEFT MENU --}}
            <div class="flex items-center">

                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 mr-10">

                        <img src="{{ asset('favicon/logo.png') }}"
                            class="w-8 h-8">

                        <span class="font-bold text-xl text-blue-700">

                            SIM Magang

                     </span>

                </a>

                <div class="hidden md:flex items-center space-x-8">

                    <a href="{{ route('attendance.index') }}"
                       class="text-gray-700 hover:text-blue-600 font-medium">

                        Dashboard

                    </a>

                    <a href="{{ route('attendance.index') }}"
                       class="text-gray-700 hover:text-blue-600 font-medium">

                        Absensi Saya

                    </a>

                    @if(auth()->user()->role != 'admin')
                        <a href="{{ route('participant.rekap.index') }}"
                           class="text-gray-700 hover:text-blue-600 font-medium">

                            Rekap

                        </a>
                    @endif

                    @if(auth()->user()->role == 'admin')

                        <a href="{{ route('admin.dashboard') }}"
                           class="text-gray-700 hover:text-blue-600 font-medium">

                            Dashboard Admin

                        </a>

                    @endif

                </div>

            </div>

            {{-- RIGHT MENU --}}
            <div class="hidden md:flex items-center">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button
                            class="inline-flex items-center px-4 py-2 bg-blue-50 rounded-xl text-sm font-medium text-blue-700 hover:bg-blue-100">

                            <span>

                                {{ Auth::user()->name }}

                            </span>

                            <svg class="ml-2 h-4 w-4"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M19 9l-7 7-7-7"/>

                            </svg>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link
                            :href="route('profile.edit')">

                            Profile

                        </x-dropdown-link>

                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault();
                                this.closest('form').submit();">

                                Logout

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            {{-- MOBILE BUTTON --}}
            <div class="flex items-center md:hidden">

                <button @click="open = ! open">

                    <svg class="h-6 w-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>

                    </svg>

                </button>

            </div>

        </div>

    </div>

    {{-- MOBILE MENU --}}

    <div x-show="open"
         class="md:hidden bg-white border-t">

        <div class="px-4 py-3 space-y-2">

            <a href="{{ route('attendance.index') }}"
               class="block">

                Dashboard

            </a>

            <a href="{{ route('attendance.index') }}"
               class="block">

                Absensi Saya

            </a>

            @if(auth()->user()->role == 'admin')

                <a href="{{ route('admin.dashboard') }}"
                   class="block">

                    Dashboard Admin

                </a>

            @endif

            <a href="{{ route('profile.edit') }}"
               class="block">

                Profile

            </a>

        </div>

    </div>

</nav>