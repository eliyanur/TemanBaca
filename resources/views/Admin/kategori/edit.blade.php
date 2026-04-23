@extends('layout_admin.admin')
@section('pageTitle', 'Edit Kategori Buku')

@section('content')
<div class="w-full max-w-xl mx-auto px-4 sm:px-0 font-inknut">

    <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-primary/20">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-primary to-primaryDark px-6 py-5">
            <h2 class="text-xl sm:text-2xl font-semibold text-white flex items-center gap-3">
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Kategori Buku
            </h2>

            <p class="text-white/80 text-sm mt-1">
                Perbarui informasi kategori buku
            </p>
        </div>

        <!-- FORM -->
        <div class="p-6 sm:p-8">

            <form action="{{ route('admin.kategori.update', $kategori->id) }}"
                  method="POST"
                  class="space-y-6">
                @csrf
                @method('PUT')

                <!-- NAMA -->
                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                        <i class="fa-solid fa-tags text-primary"></i>
                        Nama Kategori Buku
                    </label>

                    <input
                        type="text"
                        name="nama_kategori"
                        value="{{ $kategori->nama_kategori }}"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                               px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                               transition"
                        placeholder="Contoh: Novel, Fiksi, Pendidikan">
                </div>

                <!-- DESKRIPSI -->
                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                        <i class="fa-solid fa-align-left text-primary"></i>
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="4"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                               px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                               transition resize-none">{{ $kategori->deskripsi }}</textarea>
                </div>

                <!-- BUTTON -->
                <div class="flex flex-col sm:flex-row sm:justify-end gap-3 pt-2">

                    <a href="{{ route('admin.kategori.index') }}"
                       class="w-full sm:w-auto text-center
                              px-6 py-3 rounded-xl
                              bg-slate-100 text-slate-700 font-medium
                              hover:bg-slate-200 transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-xmark"></i>
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="w-full sm:w-auto
                               px-6 py-3 rounded-xl
                               bg-gradient-to-r from-primary to-primaryDark
                               text-white font-semibold
                               shadow-md hover:shadow-lg
                               hover:scale-[1.02] active:scale-95
                               transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-rotate"></i>
                        Update Kategori
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>
@endsection