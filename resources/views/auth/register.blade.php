<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inknut Antiqua', serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-white via-[#A2CB8B]/30 to-[#84B179]/40">

<div class="min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-5xl bg-white/80 backdrop-blur-xl
                rounded-3xl shadow-2xl overflow-hidden
                grid grid-cols-1 md:grid-cols-2 border border-white/40">

        {{-- KIRI --}}
        <div class="hidden md:flex items-center justify-center
                    bg-gradient-to-br from-[#84B179] to-[#A2CB8B] p-10">

            <img src="{{ asset('assets/register.png') }}"
                 class="max-w-sm drop-shadow-xl hover:scale-105 transition duration-500">
        </div>

        {{-- KANAN --}}
        <div class="p-8 sm:p-12 flex flex-col justify-center">

            <h2 class="text-2xl font-bold text-slate-800 mb-1">
                Daftar Akun
            </h2>
            <p class="text-sm text-slate-500 mb-6">
                Buat akun untuk menggunakan sistem
            </p>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- NAMA --}}
                <input type="text" name="name" placeholder="Nama Lengkap"
                    value="{{ old('name') }}"
                    class="w-full rounded-xl border border-slate-200
                           bg-slate-50 px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-[#84B179]/40
                           focus:border-[#84B179] transition">

                {{-- EMAIL --}}
                <input type="email" name="email" placeholder="Email"
                    value="{{ old('email') }}"
                    class="w-full rounded-xl border border-slate-200
                           bg-slate-50 px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-[#84B179]/40
                           focus:border-[#84B179] transition">

                {{-- JURUSAN --}}
                <input type="text" name="jurusan" placeholder="Jurusan"
                    value="{{ old('jurusan') }}"
                    class="w-full rounded-xl border border-slate-200
                           bg-slate-50 px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-[#84B179]/40
                           focus:border-[#84B179] transition">

                {{-- PASSWORD --}}
                <input type="password" name="password" placeholder="Password"
                    class="w-full rounded-xl border border-slate-200
                           bg-slate-50 px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-[#84B179]/40
                           focus:border-[#84B179] transition">

                {{-- KONFIRMASI --}}
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password"
                    class="w-full rounded-xl border border-slate-200
                           bg-slate-50 px-4 py-2.5 text-sm
                           focus:outline-none focus:ring-2 focus:ring-[#84B179]/40
                           focus:border-[#84B179] transition">

                {{-- BUTTON --}}
                <button type="submit"
                    class="w-full py-2.5
                           bg-gradient-to-r from-[#84B179] to-[#A2CB8B]
                           text-white
                           rounded-xl text-sm font-semibold
                           shadow-md hover:shadow-lg
                           hover:scale-105 active:scale-95
                           transition duration-300">
                    Register
                </button>

                <p class="text-sm text-center text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                       class="text-[#84B179] hover:underline font-medium">
                        Login
                    </a>
                </p>

            </form>

        </div>
    </div>
</div>

</body>
</html>