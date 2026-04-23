<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Kategori;

class PeminjamanController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategori')->latest()->get();
        $kategori = Kategori::all();

        return view('user.peminjaman', compact('buku', 'kategori'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->is_blocked) {
            return back()->with('error', 'Akun Anda diblokir sementara.');
        }

        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_kembali' => 'required|date|after_or_equal:today',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($request->jumlah > $buku->stok) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $request->buku_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'pending'
        ]);

        return redirect()->route('user.peminjaman')
            ->with('success', 'Pengajuan berhasil dikirim');
    }
}