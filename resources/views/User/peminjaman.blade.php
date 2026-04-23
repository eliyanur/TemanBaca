@extends('layout_user.user')
@section('pageTitle', 'Peminjaman Buku')

@section('content')

<div class="space-y-6 font-inknut">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
            <i class="fa-solid fa-book text-primary"></i>
            Peminjaman Buku
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Cari & pilih buku untuk dipinjam
        </p>
    </div>

    {{-- FILTER --}}
    <div class="flex flex-col sm:flex-row gap-3">

        {{-- KATEGORI --}}
        <select id="filterKategori"
            class="w-full sm:w-56 py-2 px-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary text-sm">

            <option value="all">Semua Kategori</option>

            @foreach ($kategori as $kat)
                <option value="{{ $kat->nama_kategori }}">
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach

        </select>

        <input type="text"
    id="searchInput"
    placeholder="Cari judul buku..."
    class="w-full sm:w-80 py-2 px-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary text-sm">
    </div>

    {{-- LIST BUKU --}}
    <div id="bookContainer"
         class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        @foreach ($buku as $item)
        <div class="book-card bg-white rounded-2xl shadow border border-slate-100 overflow-hidden transition hover:shadow-lg"
             data-kategori="{{ $item->kategori->nama_kategori ?? '' }}"
             data-judul="{{ strtolower($item->judul_buku) }}">

            {{-- GAMBAR (KECIL) --}}
            <div class="h-56 bg-slate-100 overflow-hidden">
                <img src="{{ asset('storage/' . $item->gambar) }}"
                     class="w-full h-full object-cover">
            </div>

            <div class="p-4 space-y-2">

                <h2 class="font-semibold text-slate-800 text-base">
                    {{ $item->judul_buku }}
                </h2>

                <p class="text-xs text-slate-500">
                    {{ $item->kategori->nama_kategori ?? '-' }}
                </p>

                <div class="flex justify-between items-center text-sm">

                    <span>
                        Stok:
                        <b class="{{ $item->stok > 0 ? 'text-green-600' : 'text-red-500' }}">
                            {{ $item->stok }}
                        </b>
                    </span>

                    @if($item->stok > 0)
                        <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">
                            Tersedia
                        </span>
                    @else
                        <span class="text-xs px-2 py-1 bg-red-100 text-red-600 rounded-full">
                            Habis
                        </span>
                    @endif

                </div>

               <div class="flex gap-2 mt-2">

    {{-- DETAIL --}}
    <a href="{{ route('user.detail', $item->id) }}"
       class="w-1/2 bg-slate-200 text-slate-700 py-2 rounded-xl text-sm text-center hover:bg-slate-300 transition">
        Detail
    </a>

    {{-- PINJAM --}}
    <button onclick="openModal('{{ $item->id }}','{{ $item->judul_buku }}')"
        class="w-1/2 bg-primary text-white py-2 rounded-xl text-sm hover:bg-primaryDark transition">
        Pinjam
    </button>

</div>

            </div>
        </div>
        @endforeach

    </div>
</div>

{{-- MODAL --}}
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
                        id="modal_judul"
                        readonly
                        class="w-full mt-1 rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm">
                </div>

                {{-- TANGGAL PINJAM --}}
                <div>
                    <label class="text-sm font-medium text-slate-700">Tanggal Pinjam</label>
                    <input type="date"
                        name="tanggal_pinjam"
                        value="{{ date('Y-m-d') }}"
                        min="{{ date('Y-m-d') }}"
                        max="{{ date('Y-m-d') }}"
                        class="w-full mt-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                        required>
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

                {{-- TANGGAL KEMBALI --}}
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
                <div class="text-xs text-slate-500 bg-slate-50 p-3 rounded-xl">
                <i class="fa-solid fa-info-circle"></i>
                Batas pengembalian otomatis: <b>7 hari</b> dari tanggal pinjam
            </div>
            </form>

        </div>
    </div>
</div>
{{-- JS MODAL --}}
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

{{-- 🔥 JS FILTER SEARCH + KATEGORI --}}
<script>
const searchInput = document.getElementById('searchInput');
const filterKategori = document.getElementById('filterKategori');
const cards = document.querySelectorAll('.book-card');

function normalizeText(text) {
    return (text || '')
        .toLowerCase()
        .replace(/\s+/g, ' ')   // rapikan spasi
        .trim();
}

function filterBooks() {
    const search = normalizeText(searchInput.value);
    const kategori = filterKategori.value.toLowerCase();

    cards.forEach(card => {
        const judul = normalizeText(card.dataset.judul);
        const kat = normalizeText(card.dataset.kategori);

        // 🔥 search lebih fleksibel (bisa partial match)
        const matchSearch = judul.includes(search);
        const matchKategori = (kategori === 'all' || kat === kategori);

        const show = matchSearch && matchKategori;

        card.classList.toggle('hidden', !show);
    });
}

searchInput.addEventListener('input', filterBooks);
filterKategori.addEventListener('change', filterBooks);
</script>

@endsection