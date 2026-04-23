@extends('layout_admin.admin')
@section('pageTitle', 'Data Peminjaman Buku')

@section('content')

<div class="space-y-6 font-inknut">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-book text-primary"></i>
                Data Peminjaman Buku
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola peminjaman buku dari user
            </p>
        </div>

    </div>

    <!-- FILTER -->
    <div class="flex flex-wrap gap-2 sm:gap-3">
        @php $status = request('status'); @endphp

        <a href="{{ route('admin.peminjaman.index') }}"
           class="px-4 py-2 text-sm rounded-xl {{ !$status ? 'bg-primary text-white' : 'bg-slate-100 text-slate-700' }}">
            Semua
        </a>

        <a href="{{ route('admin.peminjaman.index', ['status' => 'pending']) }}"
           class="px-4 py-2 text-sm rounded-xl {{ $status == 'pending' ? 'bg-yellow-500 text-white' : 'bg-yellow-100 text-yellow-700' }}">
            Menunggu
        </a>

        <a href="{{ route('admin.peminjaman.index', ['status' => 'disetujui']) }}"
           class="px-4 py-2 text-sm rounded-xl {{ $status == 'disetujui' ? 'bg-green-500 text-white' : 'bg-green-100 text-green-700' }}">
            Disetujui
        </a>

        <a href="{{ route('admin.peminjaman.index', ['status' => 'ditolak']) }}"
           class="px-4 py-2 text-sm rounded-xl {{ $status == 'ditolak' ? 'bg-red-500 text-white' : 'bg-red-100 text-red-700' }}">
            Ditolak
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-3xl shadow-lg border border-primary/10 overflow-hidden">

        <div class="p-4 sm:p-6 overflow-x-auto">

            <table class="datatable w-full text-sm">

                <thead>
                    <tr class="bg-primary/10 text-primary">
                        <th>User</th>
                        <th>Buku</th>
                        <th>Gambar</th>
                        <th>Pinjam</th>
                        <th>Kembali</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($peminjaman as $item)

                @php
                   $terlambat = $item->status == 'disetujui'
                    && \Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay()->isBefore(now()->startOfDay());

                    $kondisi = optional($item->pengembalian)->kondisi_pengembalian;
                @endphp

                <tr class="border-b hover:bg-primary/5">

                    <td class="p-3">{{ $item->user->name ?? '-' }}</td>

                    <td class="p-3 font-medium">{{ $item->buku->judul_buku ?? '-' }}</td>

                    <td class="p-3">
                        <img src="{{ asset('storage/' . $item->buku->gambar) }}"
                             class="w-14 h-18 object-cover rounded-lg shadow">
                    </td>

                    <td class="p-3">{{ $item->tanggal_pinjam }}</td>

                    <td class="p-3">{{ $item->tanggal_kembali }}</td>

                    <!-- KONDISI -->
                    <td class="p-3">
                        @if($kondisi == 'baik')
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Baik</span>

                        @elseif($kondisi == 'rusak')
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Rusak</span>

                        @elseif($kondisi == 'hilang')
                            <span class="px-2 py-1 text-xs bg-red-200 text-red-800 rounded-full">Hilang</span>

                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </td>

                    <!-- STATUS -->
                    <td class="p-3">
                        @if($item->status == 'pending')
                            <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">
                                Menunggu
                            </span>

                        @elseif($item->status == 'disetujui' && $terlambat)
                            <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full">
                                Terlambat
                            </span>

                        @elseif($item->status == 'disetujui')
                            <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                Disetujui
                            </span>

                        @elseif($item->status == 'dikembalikan')
                            <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">Dikembalikan</span>

                        @else
                            <span class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded-full">
                                Ditolak
                            </span>
                        @endif
                    </td>

                    <!-- AKSI -->
                    <td class="p-3">

                        <div class="flex gap-2 justify-center">

                            @if($item->status == 'pending')

                                <form action="{{ route('admin.peminjaman.setujui', $item->id) }}" method="POST">
                                    @csrf
                                    <button class="px-3 py-1 bg-green-500 text-white text-xs rounded-lg">
                                        Setujui
                                    </button>
                                </form>

                                <form action="{{ route('admin.peminjaman.tolak', $item->id) }}" method="POST">
                                    @csrf
                                    <button class="px-3 py-1 bg-red-500 text-white text-xs rounded-lg">
                                        Tolak
                                    </button>
                                </form>

                            @endif

                            @if($item->status == 'disetujui' || $terlambat)

                                <button
                                    onclick="openReturnModal({{ $item->id }})"
                                    class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-xs rounded-lg">
                                    Kembalikan
                                </button>

                            @endif

                            @if(in_array($kondisi, ['rusak','hilang']))

    @if(!$item->user->is_blocked)

        <form id="blockForm{{ $item->user->id }}"
            action="{{ route('admin.user.block', $item->user->id) }}"
            method="POST">
            @csrf
            <button type="button"
                onclick="confirmBlock({{ $item->user->id }})"
                class="px-3 py-1 bg-orange-500 hover:bg-orange-600 text-white text-xs rounded-lg">
                Block
            </button>
        </form>

    @else

        <form id="unblockForm{{ $item->user->id }}"
            action="{{ route('admin.user.unblock', $item->user->id) }}"
            method="POST">
            @csrf
            <button type="button"
                onclick="confirmUnblock({{ $item->user->id }})"
                class="px-3 py-1 bg-gray-500 hover:bg-gray-600 text-white text-xs rounded-lg">
                Unblock
            </button>
        </form>

    @endif

@endif
                        </div>

                    </td>

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>
    </div>
</div>

<!-- ================= MODAL RETURN (GLOBAL) ================= -->
<div id="returnModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-md p-6 rounded-2xl shadow-xl">

        <h2 class="text-lg font-semibold mb-4">Kembalikan Buku</h2>

        <form id="returnForm" method="POST">
            @csrf

            <label class="text-sm text-slate-600">Kondisi Buku</label>

            <select name="kondisi"
                    class="w-full mt-2 mb-4 border rounded-xl p-2"
                    required>

                <option value="">Pilih Kondisi</option>
                <option value="baik">Baik</option>
                <option value="rusak">Rusak</option>
                <option value="hilang">Hilang</option>

            </select>

            <div class="flex justify-end gap-2">

                <button type="button"
                        onclick="closeReturnModal()"
                        class="px-4 py-2 bg-gray-400 text-white rounded-xl">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-xl">
                    Proses
                </button>

            </div>

        </form>

    </div>
</div>

<!-- ================= JS ================= -->
<script>
function openReturnModal(id) {
    const modal = document.getElementById('returnModal');
    const form = document.getElementById('returnForm');

    const baseUrl = "{{ url('admin/peminjaman/kembalikan') }}";
    form.action = baseUrl + '/' + id;

    modal.classList.remove('hidden');
}

function closeReturnModal() {
    document.getElementById('returnModal').classList.add('hidden');
}
</script>

@endsection

@push('scripts')
<script>
function confirmBlock(id) {
    Swal.fire({
        title: 'Block User?',
        text: 'User tidak bisa meminjam lagi!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Block',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('blockForm' + id).submit();
        }
    });
}

function confirmUnblock(id) {
    Swal.fire({
        title: 'Unblock User?',
        text: 'User bisa meminjam kembali',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Unblock',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('unblockForm' + id).submit();
        }
    });
}
</script>
@endpush