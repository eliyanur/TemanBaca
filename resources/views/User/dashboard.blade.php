@extends('layout_user.user')

@section('content')

<div class="space-y-6" style="font-family: 'Inknut Antiqua', serif;">

        <!-- CARD HEADER -->
        <div class="bg-gradient-to-r from-[#84B179] to-[#A2CB8B]
                    rounded-3xl p-6 flex justify-between items-center
                    text-white shadow-lg">

            <!-- TEXT -->
            <div>
                <h1 class="text-2xl font-bold">
                    Hallo {{ Auth::user()->name }},
                </h1>
                <p class="text-sm mt-2 text-white/90 leading-relaxed">
                    Selamat datang di TemanBaca <br>
                    Mari jelajahi dunia lewat membaca
                </p>
            </div>

            <!-- ICON -->
            <div class="text-5xl opacity-90">
                <i class="fa-solid fa-book-open"></i>
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">

            <!-- DIPINJAM -->
            <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-[#E8F5BD] text-[#84B179] text-xl">
                    <i class="fa-solid fa-book"></i>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Sedang dipinjam</p>
                    <h2 class="font-bold text-lg text-slate-800">{{ $dipinjam }} Buku</h2>
                </div>

            </div>

            <!-- TELAT -->
            <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-red-100 text-red-500 text-xl">
                    <i class="fa-solid fa-rotate-left"></i>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Telat Pengembalian</p>
                    <h2 class="font-bold text-lg text-slate-800">{{ $telat }} Buku</h2>
                </div>

            </div>

            <!-- FAVORIT -->
            <div class="bg-white rounded-2xl p-5 flex items-center gap-4 shadow-sm hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center
                            rounded-xl bg-pink-100 text-pink-500 text-xl">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Menunggu</p>
                    <h2 class="font-bold text-lg text-slate-800">{{ $menunggu }} Buku</h2>
                </div>

            </div>

    

    </div>

</div>

@endsection