<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TemanBaca</title>

    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inknut Antiqua', serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-[#A2CB8B]/30 via-white to-[#84B179]/40 text-slate-800 scroll-smooth">

<!-- NAVBAR -->
<nav class="fixed top-0 inset-x-0 z-50 h-16
            bg-white/70 backdrop-blur-xl
            border-b border-[#84B179]/30 shadow-sm">

    <div class="max-w-7xl mx-auto px-5 h-full flex items-center justify-between">

        <span class="font-semibold text-[#84B179] text-base tracking-wide">
            TemanBaca
        </span>

        <div class="hidden md:flex items-center gap-8 text-sm text-slate-600">
            <a href="#home" class="hover:text-[#84B179] transition">Beranda</a>
            <a href="#keunggulan" class="hover:text-[#84B179] transition">Keunggulan</a>
        </div>

        <div class="hidden md:flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-xl
                          bg-[#84B179] text-white text-sm font-semibold
                          hover:bg-[#A2CB8B] transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-xl text-sm
                          border border-[#84B179] text-[#84B179]
                          hover:bg-[#84B179] hover:text-white transition">
                    Register
                </a>
            @else
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 rounded-xl
                          bg-[#84B179] text-white text-sm font-semibold">
                    Dashboard
                </a>
            @endguest
        </div>

        <button id="hamburger" class="md:hidden flex flex-col gap-1.5">
            <span class="w-6 h-0.5 bg-slate-700"></span>
            <span class="w-6 h-0.5 bg-slate-700"></span>
            <span class="w-6 h-0.5 bg-slate-700"></span>
        </button>
    </div>

    <!-- MOBILE -->
    <div id="mobile-menu"
         class="hidden md:hidden bg-white border-t border-[#84B179]
                px-5 py-4 space-y-3 text-sm shadow-lg">

        <a href="#home">Beranda</a>
        <a href="#keunggulan">Keunggulan</a>

        <a href="{{ route('login') }}"
           class="block text-center px-4 py-2 rounded-xl
                  bg-[#84B179] text-white">
            Login
        </a>

        <a href="{{ route('register') }}"
           class="block text-center px-4 py-2 rounded-xl
                  border border-[#84B179] text-[#84B179]">
            Register
        </a>
    </div>
</nav>

<!-- HERO -->
<section id="home"
class="relative pt-28 pb-16 px-5 max-w-7xl mx-auto
       grid md:grid-cols-2 gap-10 items-center">

    <!-- EFFECT -->
    <div class="absolute top-20 left-1/2 -translate-x-1/2
                w-[400px] h-[400px]
                bg-[#84B179] rounded-full blur-3xl opacity-20 -z-10"></div>

    <!-- IMAGE -->
    <div class="flex justify-center">
        <img src="{{ asset('assets/landing.png') }}"
             class="w-40 md:w-56 drop-shadow-xl
                    hover:scale-105 transition duration-500">
    </div>

    <!-- TEXT -->
    <div class="text-center md:text-left">

        <h1 class="text-2xl md:text-4xl font-bold leading-snug">
            Sistem Peminjaman
            <span class="block text-[#84B179]">
                Buku Perpustakaan
            </span>
        </h1>

        <p class="mt-4 text-slate-600 text-sm md:text-base leading-relaxed max-w-md mx-auto md:mx-0">
            Temukan dan pinjam buku favoritmu dengan mudah.
            Pantau status peminjaman secara praktis dan terorganisir.
        </p>

        <div class="mt-6">
            <a href="{{ route('login') }}"
               class="px-6 py-2.5 text-sm
                      bg-[#84B179] text-white
                      rounded-xl font-semibold
                      shadow-md hover:scale-105 transition">
                Pinjam Buku
            </a>
        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section id="keunggulan" class="py-20 px-6 bg-white">

    <div class="max-w-6xl mx-auto text-center">

        <h2 class="text-2xl md:text-3xl font-semibold mb-3">
            Kenapa TemanBaca?
        </h2>

        <p class="text-slate-600 text-sm md:text-base mb-12">
            Solusi praktis untuk mengelola peminjaman buku secara digital.
        </p>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- CARD -->
            <div class="p-6 rounded-2xl
                        border border-[#84B179]/20
                        hover:shadow-lg transition">

                <div class="w-12 h-12 mx-auto mb-4 rounded-lg
                            bg-[#84B179] text-white flex items-center justify-center">
                    <i class="fa-solid fa-bolt"></i>
                </div>

                <h3 class="font-semibold text-sm mb-2">Cepat</h3>
                <p class="text-xs text-slate-600">
                    Proses peminjaman buku lebih praktis tanpa antri.
                </p>
            </div>

            <!-- CARD -->
            <div class="p-6 rounded-2xl
                        border border-[#84B179]/20
                        hover:shadow-lg transition">

                <div class="w-12 h-12 mx-auto mb-4 rounded-lg
                            bg-[#84B179] text-white flex items-center justify-center">
                    <i class="fa-solid fa-book"></i>
                </div>

                <h3 class="font-semibold text-sm mb-2">Terkelola</h3>
                <p class="text-xs text-slate-600">
                    Data buku dan peminjaman tersimpan rapi.
                </p>
            </div>

            <!-- CARD -->
            <div class="p-6 rounded-2xl
                        border border-[#84B179]/20
                        hover:shadow-lg transition">

                <div class="w-12 h-12 mx-auto mb-4 rounded-lg
                            bg-[#84B179] text-white flex items-center justify-center">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <h3 class="font-semibold text-sm mb-2">Terpantau</h3>
                <p class="text-xs text-slate-600">
                    Cek status peminjaman kapan saja.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-[#84B179] text-white py-5 text-center">
    <p class="text-xs">
        © {{ date('Y') }} TemanBaca
    </p>
</footer>

<script>
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobile-menu');

hamburger.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
});
</script>

</body>
</html>