<nav x-data="{ isOpen: false, scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })"
    :class="scrolled ? 'fixed bg-white shadow-md' : 'absolute bg-transparent'"
    class="top-0 left-0 w-full z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6 sm:px-10 lg:px-24 py-4">
        <!-- Logo -->
        <div class="flex items-center space-x-2">
            <img src="{{ asset('images/logo.PNG') }}" alt="Logo" class="h-14 w-auto">
        </div>

        <!-- Menu Tengah (Desktop) -->
        @php
            $isHome = request()->is('/');
        @endphp

        <div class="hidden md:flex space-x-8">
            <a href="/" :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                class="hover:text-green-600 font-medium transition">
                Beranda
            </a>
            <a href="{{ route('profil.masjid.user') }}"
                :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                class="hover:text-green-600 font-medium transition">
                Profil
            </a>
            <a href="{{ route('kegiatan.user') }}"
                :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                class="hover:text-green-600 font-medium transition">
                Kegiatan
            </a>
            <a href="{{ route('gallery.index') }}" :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                class="hover:text-green-600 font-medium transition">
                Galeri
            </a>
            <!-- Dropdown Pendidikan (Desktop) -->
            <div x-data="{ openDropdown: false }" class="relative">
                <button @mouseenter="openDropdown = true" @mouseleave="openDropdown = false" type="button"
                    :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                    class="hover:text-green-600 font-medium transition flex items-center gap-1">
                    Pendidikan
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': openDropdown }"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Submenu -->
                <div x-show="openDropdown" @mouseenter="openDropdown = true" @mouseleave="openDropdown = false"
                    x-transition
                    class="absolute left-0 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg w-48 z-50">
                    <ul class="py-2 text-sm text-gray-700">
                        <li class="border-b">
                            <a href="/pendidikan/perpustakaan" class="block px-4 py-2 hover:bg-gray-100">Perpustakaan
                                Online</a>
                        </li>
                        <li class="border-b">
                            <a href="/pendidikan/artikel" class="block px-4 py-2 hover:bg-gray-100">Artikel Islami</a>
                        </li>
                        <li>
                            <a href="/pendidikan/kajian" class="block px-4 py-2 hover:bg-gray-100">Kajian Video</a>
                        </li>
                    </ul>
                </div>
            </div>

            <a href="{{ route('donasi.show') }}" :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                class="hover:text-green-600 font-medium transition">
                Donasi
            </a>
            <a href="#" :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                class="hover:text-green-600 font-medium transition">
                Kontak
            </a>
        </div>

        <!-- Tombol Login/Register (Desktop) -->
        <div class="hidden md:block">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            :class="scrolled
                                ?
                                'text-gray-800 border-gray-800' :
                                '{{ $isHome ? 'text-white border-white' : 'text-black border-black' }}'"
                            class="inline-block px-5 py-1.5 border rounded-sm text-sm leading-normal hover:text-green-600 transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-green-600 text-white px-5 py-2 rounded-3xl hover:bg-green-700 transition font-medium">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                                class="inline-block px-5 py-1.5 font-medium leading-normal hover:text-green-600 transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>

        <!-- Tombol Toggle (Mobile) -->
        <div class="md:hidden">
            <button @click="isOpen = !isOpen"
                :class="scrolled ? 'text-gray-800' : '{{ $isHome ? 'text-white' : 'text-black' }}'"
                class="focus:outline-none">
                <svg x-show="!isOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="isOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div x-show="isOpen" x-transition class="md:hidden bg-white shadow-md">
        <div class="flex flex-col space-y-2 px-6 py-4">
            <a href="/" class="text-slate-700 hover:text-green-600 font-medium">Beranda</a>
            <a href="{{ route('profil.masjid.user') }}"
                class="text-slate-700 hover:text-green-600 font-medium">Profil</a>
            <a href="{{ route('kegiatan.user') }}" class="text-slate-700 hover:text-green-600 font-medium">Kegiatan</a>
            <a href="{{ route('gallery.index') }}" class="text-slate-700 hover:text-green-600 font-medium">Galeri</a>
            <!-- Dropdown Pendidikan (Mobile) -->
            <div x-data="{ openMobileDropdown: false }">
                <button @click="openMobileDropdown = !openMobileDropdown"
                    class="flex items-center justify-between w-full text-slate-700 hover:text-green-600 font-medium">
                    <span>Pendidikan</span>
                    <svg :class="{ 'rotate-180': openMobileDropdown }"
                        class="w-4 h-4 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Submenu -->
                <div x-show="openMobileDropdown" x-transition class="pl-4 mt-2 space-y-1">
                    <a href="/pendidikan/perpustakaan"
                        class="block text-sm text-gray-600 hover:text-green-600">Perpustakaan Online</a>
                    <a href="/pendidikan/artikel" class="block text-sm text-gray-600 hover:text-green-600">Artikel
                        Islami</a>
                    <a href="/pendidikan/kajian" class="block text-sm text-gray-600 hover:text-green-600">Kajian Video</a>
                </div>
            </div>

            <a href="{{ route('donasi.show') }}" class="text-slate-700 hover:text-green-600 font-medium">Donasi</a>
            <a href="#" class="text-slate-700 hover:text-green-600 font-medium">Kontak</a>
            <a href="{{ route('login') }}"
                class="bg-green-600 text-white text-center px-5 py-2 rounded-md hover:bg-green-700 transition">Login</a>
        </div>
    </div>
</nav>
