@extends('layout_admin.admin')

@section('pageTitle', 'Data Buku')

@section('content')
<div class="space-y-6 font-inknut">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-book text-primary"></i>
                Data Buku
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola data buku di perpustakaan
            </p>
        </div>

        <a href="{{ route('admin.buku.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5
                  rounded-xl bg-gradient-to-r from-primary to-primaryDark
                  text-white text-sm font-semibold
                  shadow-md hover:shadow-lg
                  hover:scale-[1.02] active:scale-95 transition">
            <i class="fa-solid fa-plus"></i>
            Tambah Buku
        </a>

    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="px-4 py-3 rounded-xl bg-green-100 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE CARD -->
    <div class="bg-white rounded-3xl shadow-lg border border-primary/10 overflow-hidden">

        <div class="p-4 sm:p-6">

    <table class="datatable w-full min-w-[900px] text-sm">

                <thead>
                    <tr class="bg-primary/10 text-primary">
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Judul</th>
                        <th class="px-4 py-3 text-left">Gambar</th> <!-- ✅ TAMBAHAN -->
                        <th class="px-4 py-3 text-left">Pengarang</th>
                        <th class="px-4 py-3 text-left">Penerbit</th>
                        <th class="px-4 py-3 text-left">Tahun</th>
                        <th class="px-4 py-3 text-left">Kondisi</th>
                        <th class="px-4 py-3 text-left">Stok</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($buku as $item)
                    <tr class="border-b border-slate-100 hover:bg-primary/5 transition">

                        <td class="px-4 py-3 text-slate-600">
                            {{ $loop->iteration }}
                        </td>

                        <!-- JUDUL -->
                        <td class="px-4 py-3 font-medium text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-book text-primary text-xs"></i>
                            {{ $item->judul_buku }}
                        </td>

                        <!-- GAMBAR -->
                        <td class="px-4 py-3">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                     alt="gambar"
                                     class="w-12 h-12 object-cover rounded-lg border">
                            @else
                                <span class="text-slate-400 text-xs italic">Tidak ada</span>
                            @endif
                        </td>

                        <!-- DATA -->
                        <td class="px-4 py-3 text-slate-600">
                            {{ $item->pengarang }}
                        </td>

                        <td class="px-4 py-3 text-slate-600">
                            {{ $item->penerbit }}
                        </td>

                        <td class="px-4 py-3 text-slate-600">
                            {{ $item->tahun_terbit }}
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-white text-xs
                                {{ $item->kondisi == 'baik' ? 'bg-green-500' : 'bg-red-500' }}">
                                {{ $item->kondisi }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-slate-700 font-medium">
                            {{ $item->stok }}
                        </td>

                        <!-- AKSI -->
                        <td class="px-4 py-3">
                            <div class="flex gap-3 justify-center">

                                <a href="{{ route('admin.buku.show', $item->id) }}"
                                   class="px-3 py-1.5 rounded-lg bg-blue-500 hover:bg-blue-600
                                          text-white text-xs flex items-center gap-1 transition">
                                    <i class="fa-solid fa-eye"></i>
                                    Detail
                                </a>

                                <a href="{{ route('admin.buku.edit', $item->id) }}"
                                   class="px-3 py-1.5 rounded-lg bg-yellow-400 hover:bg-yellow-500
                                          text-white text-xs flex items-center gap-1 transition">
                                    <i class="fa-solid fa-pen"></i>
                                    Edit
                                </a>

                                <form action="{{ route('admin.buku.destroy', $item->id) }}"
                                      method="POST"
                                      class="delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                        class="delete-btn px-3 py-1.5 rounded-lg bg-red-500 hover:bg-red-600
                                               text-white text-xs flex items-center gap-1 transition">
                                        <i class="fa-solid fa-trash"></i>
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>
</div>
@endsection