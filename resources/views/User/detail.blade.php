@extends('layout_user.user')
@section('pageTitle', 'Detail Buku')

@section('content')

<div class="max-w-5xl mx-auto space-y-6 font-inknut">

    {{-- BACK --}}
    <a href="{{ route('user.peminjaman') }}"
       class="text-sm text-slate-600 hover:text-primary flex items-center gap-2">
        ← Kembali
    </a>

    {{-- CARD DETAIL --}}
    <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden">

        <div class="grid grid-cols-1 md:grid-cols-2">

            {{-- GAMBAR --}}
            <div class="h-96 bg-slate-100 overflow-hidden">
                <img src="{{ asset('storage/' . $buku->gambar) }}"
                     class="w-full h-full object-cover">
            </div>

            {{-- INFO --}}
            <div class="p-6 space-y-4">

                <h1 class="text-2xl font-bold text-slate-800">
                    {{ $buku->judul }}
                </h1>

                <p class="text-sm text-slate-500">
                    Kategori:
                    <span class="font-medium text-slate-700">
                        {{ $buku->kategori->nama_kategori ?? '-' }}
                    </span>
                </p>

                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $buku->deskripsi ?? 'Tidak ada deskripsi untuk buku ini.' }}
                </p>

                {{-- DETAIL INFO --}}
                <div class="grid grid-cols-2 gap-3 text-sm">

                    <div>
                        <p class="text-slate-500">Pengarang</p>
                        <p class="font-semibold">{{ $buku->pengarang ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Penerbit</p>
                        <p class="font-semibold">{{ $buku->penerbit ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Tahun Terbit</p>
                        <p class="font-semibold">{{ $buku->tahun_terbit ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-slate-500">Kondisi</p>
                        <p class="font-semibold capitalize">{{ $buku->kondisi ?? '-' }}</p>
                    </div>

                </div>

                {{-- STOK --}}
                <div class="flex items-center gap-2 text-sm mt-2">
                    <span>Stok:</span>
                    <b class="{{ $buku->stok > 0 ? 'text-green-600' : 'text-red-500' }}">
                        {{ $buku->stok }}
                    </b>

                    @if($buku->stok > 0)
                        <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">
                            Tersedia
                        </span>
                    @else
                        <span class="text-xs px-2 py-1 bg-red-100 text-red-600 rounded-full">
                            Habis
                        </span>
                    @endif
                </div>

                {{-- BUTTON --}}
                <div class="flex gap-2 mt-4">

                    @if($buku->stok > 0)
                        <button onclick="openModal('{{ $buku->id }}','{{ $buku->judul_buku }}')"
                            class="w-full bg-primary text-white py-2 rounded-xl hover:bg-primaryDark transition">
                            Ajukan Peminjaman
                        </button>
                    @else
                        <button disabled
                            class="w-full bg-gray-400 text-white py-2 rounded-xl cursor-not-allowed">
                            Tidak Tersedia
                        </button>
                    @endif

                </div>

            </div>
        </div>
    </div>
</div>

{{-- MODAL PINJAM --}}
<div id="modalPinjam"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 font-inknut">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden border border-primary/20">

        {{-- HEADER --}}
        <div class="bg-gradient-to-r from-primary to-primaryDark px-6 py-5">
            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                <i class="fa-solid fa-book-open"></i>
                Ajukan Peminjaman Buku
            </h2>
            <p class="text-white/80 text-xs mt-1">
                Pastikan data pinjaman sudah benar
            </p>
        </div>

        {{-- FORM --}}
        <div class="p-6 space-y-4">

            <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
                @csrf

                <input type="hidden" name="buku_id" id="modal_buku_id">

                {{-- JUDUL --}}
                <div>
                    <label class="text-sm font-medium text-slate-700">Judul Buku</label>
                    <input type="text"
                        id="judul_buku"
                        readonly
                        class="w-full mt-1 rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm">
                </div>

                {{-- JUMLAH --}}
                <div>
                    <label class="text-sm font-medium text-slate-700">Jumlah Pinjam</label>
                    <input type="number"
                        name="jumlah"
                        min="1"
                        class="w-full mt-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                        placeholder="Contoh: 1"
                        required>
                </div>

                {{-- TANGGAL --}}
                <div>
                    <label class="text-sm font-medium text-slate-700">Tanggal Kembali</label>
                    <input type="date"
                        name="tanggal_kembali"
                        class="w-full mt-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                        required>
                </div>

                {{-- BUTTON --}}
                <div class="flex gap-3 pt-2">

                    <button type="button"
                        onclick="closeModal()"
                        class="w-1/2 bg-slate-100 text-slate-700 py-3 rounded-xl hover:bg-slate-200 transition">
                        Batal
                    </button>

                    <button type="submit"
                        class="w-1/2 bg-gradient-to-r from-primary to-primaryDark text-white py-3 rounded-xl hover:scale-[1.02] transition">
                        Ajukan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
{{-- SCRIPT --}}
<script>
function openModal(id, judul){
    document.getElementById('modalPinjam').classList.remove('hidden');
    document.getElementById('modal_buku_id').value = id;
    document.getElementById('modal_judul').value = judul;
}

function closeModal(){
    document.getElementById('modalPinjam').classList.add('hidden');
}
</script>

@endsection