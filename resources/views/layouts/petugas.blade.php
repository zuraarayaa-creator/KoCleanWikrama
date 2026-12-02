<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Petugas - KOCLEAN Kokurikuler')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex flex-col" style="background-color: #F4FBF7; background-image: url('{{ asset('images/latar.svg') }}'); background-repeat: repeat; background-size: 240px 240px;">

    @php
        $sampahUrl = \Illuminate\Support\Facades\Route::has('petugas.sampah.index')
            ? route('petugas.sampah.index')
            : (\Illuminate\Support\Facades\Route::has('petugas.piket.index')
                ? route('petugas.piket.index')
                : '#');
    @endphp

    <!-- Navbar Petugas -->
    <header class="w-full bg-[#18381E] text-white px-6 md:px-14 py-2.5 flex flex-wrap items-center justify-between shadow-md sticky top-0 z-40">
        <!-- Logo KOCLEAN Kapsul -->
        <div class="flex items-center gap-4">
            <a href="{{ $sampahUrl }}" class="bg-white px-5 py-2 rounded-3xl shadow-sm flex items-center justify-center">
                <img src="{{ asset('images/logo koclean.png') }}" alt="KOCLEAN" class="h-11 w-auto object-contain">
            </a>
        </div>

        <!-- Menu Navigasi Petugas -->
        <nav class="flex flex-wrap items-center gap-6 md:gap-12 text-xs md:text-sm font-semibold">
            @if (\Illuminate\Support\Facades\Route::has('petugas.sampah.index'))
                <a href="{{ route('petugas.sampah.index') }}"
                   class="hover:text-green-300 text-center leading-tight pb-1 {{ request()->routeIs('petugas.sampah.*') ? 'border-b-2 border-white text-white' : 'text-green-100' }}">
                    Data Sampah dan<br>Grafik Sampah
                </a>
            @endif
            <a href="{{ route('petugas.kehadiran.index') }}"
               class="hover:text-green-300 text-center leading-tight pb-1 {{ request()->routeIs('petugas.kehadiran.*') ? 'border-b-2 border-white text-white' : 'text-green-100' }}">
                Petugas<br>kokurikuler
            </a>
            <a href="{{ route('petugas.dokumentasi.index') }}"
               class="hover:text-green-300 pb-1 {{ request()->routeIs('petugas.dokumentasi.*') ? 'border-b-2 border-white text-white' : 'text-green-100' }}">
                Dokumentasi
            </a>
            <a href="{{ route('petugas.piket.index') }}"
               class="hover:text-green-300 pb-1 {{ request()->routeIs('petugas.piket.*') ? 'border-b-2 border-white text-white' : 'text-green-100' }}">
                Piket toilet
            </a>
        </nav>

        <!-- Info User & LogOut -->
        <div class="flex items-center gap-3">
            <span class="hidden lg:inline-block text-xs bg-white/10 px-3 py-1.5 rounded-full text-green-100">
                Halo, <strong class="text-white">{{ Auth::user()->nama_lengkap ?? Auth::user()->username }}</strong>
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-[#561C1C] hover:bg-[#3f1313] text-white text-xs md:text-sm font-bold px-6 py-2 rounded-xl shadow transition">
                    LogOut
                </button>
            </form>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Seimbang & Rapi -->
    <footer class="mt-auto w-full bg-white/60 backdrop-blur-md border-t border-[#2E7D5B]/20 shadow-[0_-2px_10px_rgba(24,56,30,0.04)] py-3.5 px-6 md:px-14">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#18381E]">
            <div class="flex items-center gap-2 font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-[#2E7D5B]"></span>
                <span>Bersama Wujudkan Sekolah Yang Bersih Dan Nyaman</span>
            </div>
            <span class="text-[11px] font-medium text-[#2E7D5B]">
                KOCLEAN • SMK Wikrama Bogor
            </span>
        </div>
    </footer>

</body>
</html>