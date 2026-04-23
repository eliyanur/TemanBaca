@extends('layout_admin.admin')

@section('pageTitle', 'Detail Buku')

@section('content')
<div class="w-full max-w-3xl mx-auto px-4 sm:px-0 font-inknut">

    <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-primary/20">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-primary to-primaryDark px-6 py-5">
            <h2 class="text-xl sm:text-2xl font-semibold text-white flex items-center gap-3">
                <i class="fa-solid fa-book-open"></i>
                Detail Buku
            </h2>

            <p class="text-white/80 text-sm mt-1">
                Informasi lengkap buku
            </p>
        </div>

       <!-- CONTENT -->
<div class="p-6 sm:p-8">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">

        <!-- KIRI: GAMBAR -->
        <div class="md:col-span-1 flex justify-center">
            @if($buku->gambar)
                <img src="{{ asset('storage/' . $buku->gambar) }}"
                     class="w-40 h-56 md:w-full md:h-auto object-cover rounded-xl shadow border">
            @else
                <div class="w-40 h-56 md:w-full flex items-center justify-center 
                            bg-slate-100 rounded-xl text-slate-400 text-sm">
                    Tidak ada gambar
                </div>
            @endif
        </div>

        <!-- KANAN: DATA -->
        <div class="md:col-span-2 space-y-4 text-sm">

            <div>
                <p class="text-slate-500">Judul Buku</p>
                <p class="font-semibold text-lg text-slate-800">
                    {{ $buku->judul_buku }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <p class="text-slate-500">Kategori</p>
                    <p class="font-medium text-slate-800">
                        {{ $buku->kategori->nama_kategori ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Tahun Terbit</p>
                    <p class="font-medium text-slate-800">
                        {{ $buku->tahun_terbit }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Pengarang</p>
                    <p class="font-medium text-slate-800">
                        {{ $buku->pengarang }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Penerbit</p>
                    <p class="font-medium text-slate-800">
                        {{ $buku->penerbit }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Stok</p>
                    <p class="font-medium text-slate-800">
                        {{ $buku->stok }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Kondisi</p>
                    <span class="px-3 py-1 rounded-full text-white text-xs
                        {{ $buku->kondisi == 'baik' ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ $buku->kondisi }}
                    </span>
                </div>

            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6">

                <a href="{{ route('admin.buku.index') }}"
                   class="px-5 py-2.5 rounded-xl bg-slate-100
                          text-sm font-medium text-slate-700
                          hover:bg-slate-200 transition flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>

                <a href="{{ route('admin.buku.edit', $buku->id) }}"
                   class="px-5 py-2.5 rounded-xl bg-yellow-400 hover:bg-yellow-500
                          text-white text-sm font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-pen"></i>
                    Edit
                </a>

            </div>

        </div>
    </div>

</div>
@endsection