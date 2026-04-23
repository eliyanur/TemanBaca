@extends('layout_user.user')
@section('pageTitle', 'Riwayat Peminjaman Buku')

@section('content')

<div class="space-y-6 font-inknut">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-primary"></i>
            Riwayat Peminjaman Buku
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Semua data peminjaman & pengembalian buku
        </p>
    </div>

    {{-- BLOCK INFO --}}
    @if(auth()->user()->is_blocked)
    <div class="bg-red-100 text-red-700 px-4 py-3 rounded-xl">
        Akun Anda diblokir karena buku rusak / hilang. Hubungi petugas.
    </div>
    @endif

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-3xl shadow-lg border border-primary/10 overflow-hidden">

        <div class="p-4 sm:p-6 overflow-x-auto">

            <table id="riwayatTable" class="datatable w-full text-sm">

                <thead>
                    <tr class="bg-primary/10 text-primary">
                        <th class="px-4 py-3 text-left">Buku</th>
                        <th class="px-4 py-3 text-left">Jumlah</th>
                        <th class="px-4 py-3 text-left">Pinjam</th>
                        <th class="px-4 py-3 text-left">Kembali</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Kondisi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($peminjaman as $item)

                    @php
                        $terlambat = $item->status == 'disetujui'
                        && \Carbon\Carbon::parse($item->tanggal_kembali)->isBefore(now());

                        $pengembalian = $item->pengembalian;
                    @endphp

                    <tr class="border-b border-slate-100 hover:bg-primary/5 transition">

                        {{-- BUKU --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">

                                {{-- GAMBAR --}}
                                <img src="{{ asset('storage/' . ($item->buku->gambar ?? 'default.png')) }}"
                                    class="w-12 h-16 object-cover rounded-lg border">

                                {{-- JUDUL --}}
                                <div class="font-medium text-slate-800 text-sm leading-tight">
                                    {{ $item->buku->judul_buku ?? '-' }}
                                </div>

                            </div>
                        </td>

                        {{-- JUMLAH --}}
                        <td class="px-4 py-3">
                            {{ $item->jumlah }}
                        </td>

                        {{-- PINJAM --}}
                        <td class="px-4 py-3 text-slate-600">
                            {{ $item->tanggal_pinjam }}
                        </td>

                        {{-- KEMBALI --}}
                        <td class="px-4 py-3 text-slate-600">
                            {{ $item->tanggal_kembali }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-4 py-3">

                            @if($item->status == 'pending')
                                <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                    Menunggu
                                </span>

                            @elseif($item->status == 'disetujui' && !$terlambat)
                                <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                    Dipinjam
                                </span>

                            @elseif($terlambat)
                                <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                    Terlambat
                                </span>

                            @elseif($item->status == 'dikembalikan')
                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                    Dikembalikan
                                </span>
                            @endif

                        </td>

                        {{-- KONDISI --}}
                        <td class="px-4 py-3">

                            @if($pengembalian)
                                @if($pengembalian->kondisi_pengembalian == 'baik')
                                    <span class="text-green-600">Baik</span>
                                @elseif($pengembalian->kondisi_pengembalian == 'rusak')
                                    <span class="text-red-600">Rusak</span>
                                @elseif($pengembalian->kondisi_pengembalian == 'hilang')
                                    <span class="text-red-700 font-bold">Hilang</span>
                                @endif
                            @else
                                -
                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#riwayatTable').DataTable({
        responsive: true,
        pageLength: 5,
        language: {
            search: "Cari:",
            zeroRecords: "Tidak ada data",
            info: "_START_ - _END_ dari _TOTAL_ data"
        }
    });
});
</script>
@endpush