@extends('layout_admin.admin')
@section('pageTitle', 'Kategori Buku')

@section('content')
<div class="space-y-6 font-inknut">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-book text-primary"></i>
                Kategori Buku
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola kategori buku di perpustakaan
            </p>
        </div>

        <a href="{{ route('admin.kategori.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5
                  rounded-xl bg-gradient-to-r from-primary to-primaryDark
                  text-white text-sm font-semibold
                  shadow-md hover:shadow-lg
                  hover:scale-[1.02] active:scale-95 transition">
            <i class="fa-solid fa-plus"></i>
            Tambah Kategori
        </a>

    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-3xl shadow-lg border border-primary/10 overflow-hidden">

        <div class="p-4 sm:p-6">

            <table class="datatable w-full text-sm">
                <thead>
                    <tr class="bg-primary/10 text-primary">
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Nama Kategori</th>
                        <th class="px-4 py-3 text-left hidden md:table-cell">Deskripsi</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($kategori as $item)
                    <tr class="border-b border-slate-100 hover:bg-primary/5 transition">

                        <td class="px-4 py-3 text-slate-600">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3 font-medium text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-tag text-primary text-xs"></i>
                            {{ $item->nama_kategori }}
                        </td>

                        <td class="px-4 py-3 text-slate-600 hidden md:table-cell">
                            {{ $item->deskripsi ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex gap-2 justify-center">

                                <a href="{{ route('admin.kategori.edit', $item) }}"
                                   class="px-3 py-1.5 rounded-lg bg-yellow-400 hover:bg-yellow-500
                                          text-white text-xs flex items-center gap-1 transition">
                                    <i class="fa-solid fa-pen"></i>
                                    Edit
                                </a>

                                <form action="{{ route('admin.kategori.destroy', $item) }}"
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