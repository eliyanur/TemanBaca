<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Proses pengembalian buku
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'kondisi' => 'required|in:baik,rusak,hilang',
        ]);

        $peminjaman = Peminjaman::with('buku', 'user')->findOrFail($id);

        // Cek telat
        $terlambat = Carbon::parse($peminjaman->tanggal_kembali)->isBefore(now());

        // SIMPAN DATA PENGEMBALIAN
        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_kembali' => now(),
            'kondisi_pengembalian' => $request->kondisi,
        ]);

        // UPDATE STATUS PEMINJAMAN
        $peminjaman->update([
            'status' => 'dikembalikan'
        ]);

        // UPDATE STOK BUKU
        $peminjaman->buku->increment('stok', $peminjaman->jumlah);

        // ❗ LOGIKA KONDISI
        if ($request->kondisi == 'rusak' || $request->kondisi == 'hilang') {
            $peminjaman->user->update([
                'is_blocked' => true
            ]);
        }

return redirect()->back()->with('success', 'Pengembalian berhasil');
    }
}