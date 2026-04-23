<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanBukuController extends Controller
{
    //  LIST PEMINJAMAN (ADMIN DASHBOARD)
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->get();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    // ✔ SETUJUI PEMINJAMAN
    public function setujui($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        // update status
        $pinjam->status = 'disetujui';
        $pinjam->save();

        // kurangi stok buku
        $buku = Buku::find($pinjam->buku_id);

        if ($buku) {
            $buku->stok -= $pinjam->jumlah;
            $buku->save();
        }

        return back()->with('success', 'Peminjaman disetujui');
    }

    //  TOLAK PEMINJAMAN
    public function tolak($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        $pinjam->status = 'ditolak';
        $pinjam->save();

        return back()->with('success', 'Peminjaman ditolak');
    }

    //  DETAIL PEMINJAMAN (OPTIONAL)
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->findOrFail($id);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }
}