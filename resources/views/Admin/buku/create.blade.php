@extends('layout_admin.admin')
@section('pageTitle', 'Tambah Data Buku')

@section('content')
<div class="w-full max-w-xl mx-auto px-4 sm:px-0 font-inknut">

    <div class="bg-white rounded-3xl shadow-lg overflow-hidden border border-primary/20">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-primary to-primaryDark px-6 py-5">
            <h2 class="text-xl sm:text-2xl font-semibold text-white flex items-center gap-3">
                <i class="fa-solid fa-book-open"></i>
                Tambah Data Buku
            </h2>

            <p class="text-white/80 text-sm mt-1">
                Tambahkan data buku ke perpustakaan
            </p>
        </div>

        <!-- FORM -->
        <div class="p-6 sm:p-8">

            <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- JUDUL -->
                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                        <i class="fa-solid fa-book text-primary"></i>
                        Judul Buku
                    </label>

                    <input type="text" name="judul_buku"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                               px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                               transition"
                        placeholder="Contoh: Laskar Pelangi"
                        required>
                </div>

                <!-- PENGARANG -->
                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                        <i class="fa-solid fa-user-pen text-primary"></i>
                        Pengarang
                    </label>

                    <input type="text" name="pengarang"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                               px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                               transition"
                        placeholder="Contoh: Andrea Hirata"
                        required>
                </div>

                <!-- PENERBIT -->
                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                        <i class="fa-solid fa-building text-primary"></i>
                        Penerbit
                    </label>

                    <input type="text" name="penerbit"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                               px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                               transition"
                        placeholder="Contoh: Bentang Pustaka"
                        required>
                </div>

                <!-- GRID -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <!-- TAHUN -->
                    <div>
                        <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                            <i class="fa-solid fa-calendar text-primary"></i>
                            Tahun Terbit
                        </label>

                        <input type="number" name="tahun_terbit"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50
                                   px-4 py-3 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                                   transition"
                            required>
                    </div>

                    <!-- STOK -->
                    <div>
                        <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                            <i class="fa-solid fa-boxes-stacked text-primary"></i>
                            Stok
                        </label>

                        <input type="number" name="stok"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50
                                   px-4 py-3 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                                   transition"
                            required>
                    </div>

                </div>

                <!-- KATEGORI -->
                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                        <i class="fa-solid fa-tags text-primary"></i>
                        Kategori Buku
                    </label>

                    <select name="kategori_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                               px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                               transition"
                        required>

                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- KONDISI -->
                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                        <i class="fa-solid fa-screwdriver-wrench text-primary"></i>
                        Kondisi Buku
                    </label>

                    <select name="kondisi"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                               px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                               transition">

                        <option value="baik">Baik</option>
                        <option value="rusak">Rusak</option>

                    </select>
                </div>

                <!-- GAMBAR -->
                <div>
                    <label class="flex items-center gap-2 text-sm font-medium text-slate-700 mb-2">
                        <i class="fa-solid fa-image text-primary"></i>
                        Gambar Buku
                    </label>

                    <input type="file" name="gambar"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50
                            px-4 py-3 text-sm
                            focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary
                            transition"
                        accept="image/*">

                    <p class="text-xs text-slate-400 mt-1">
                        Format: jpg, png, jpeg (max 2MB)
                    </p>
                </div>
                <!-- BUTTON -->
                <div class="flex flex-col sm:flex-row sm:justify-end gap-3 pt-2">

                    <a href="{{ route('admin.buku.index') }}"
                       class="w-full sm:w-auto text-center
                              px-6 py-3 rounded-xl
                              bg-slate-100 text-slate-700 font-medium
                              hover:bg-slate-200 transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-xmark"></i>
                        Batal
                    </a>

                    <button type="submit"
                        class="w-full sm:w-auto
                               px-6 py-3 rounded-xl
                               bg-gradient-to-r from-primary to-primaryDark
                               text-white font-semibold
                               shadow-md hover:shadow-lg
                               hover:scale-[1.02] active:scale-95
                               transition flex items-center justify-center gap-2">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Buku
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>
@endsection