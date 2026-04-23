<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

            <img
                src="{{ asset('assets/login.png') }}"
                alt="Login Illustration"
                class="max-w-sm drop-shadow-xl hover:scale-105 transition duration-500"
            >
        </div>

        {{-- KANAN --}}
        <div class="p-8 sm:p-12 flex flex-col justify-center">

            <h2 class="text-2xl font-bold text-slate-800 mb-1">
                Login Sistem
            </h2>
            <p class="text-sm text-slate-500 mb-6">
                Masuk untuk mengakses aplikasi
            </p>

            {{-- STATUS --}}
            @if (session('status'))
                <div class="mb-4 text-sm text-[#84B179] font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- USERNAME --}}
                <div>
                    <label class="text-sm font-medium text-slate-600">
                        Username
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="mt-1 w-full rounded-xl border border-slate-200
                               bg-slate-50 px-4 py-2.5 text-sm
                               focus:outline-none focus:ring-2 focus:ring-[#84B179]/40
                               focus:border-[#84B179] transition"
                    >
                    @error('name')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="relative">
                    <label class="text-sm font-medium text-slate-600">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        class="mt-1 w-full rounded-xl border border-slate-200
                               bg-slate-50 px-4 py-2.5 pr-10 text-sm
                               focus:outline-none focus:ring-2 focus:ring-[#84B179]/40
                               focus:border-[#84B179] transition"
                    >

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-3 top-9 text-slate-500 hover:text-[#84B179] transition"
                    >
                        <i id="eyeIcon" class="fa-solid fa-eye"></i>
                    </button>

                    @error('password')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- REMEMBER --}}
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-slate-300 text-[#84B179] focus:ring-[#84B179]"
                        >
                        Ingat saya
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-[#84B179] hover:underline">
                            Lupa Password?
                        </a>
                    @endif
                </div>

                {{-- BUTTON --}}
                <div class="flex items-center justify-between pt-2">

                    <!-- KEMBALI -->
                    <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-2 px-4 py-2
                            rounded-xl bg-slate-100
                            text-slate-600 text-sm font-medium
                            hover:bg-[#84B179] hover:text-white
                            transition duration-300">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>

                    <!-- LOGIN -->
                    <button
                        type="submit"
                        class="px-6 py-2.5
                            bg-gradient-to-r from-[#84B179] to-[#A2CB8B]
                            text-white
                            rounded-xl font-semibold
                            shadow-md hover:shadow-lg
                            hover:scale-105 active:scale-95
                            transition duration-300"
                    >
                        Login
                    </button>

                </div>
            </form>

        </div>
    </div>
</div>

<script src="{{ asset('js/login.js') }}"></script>
</body>
</html>