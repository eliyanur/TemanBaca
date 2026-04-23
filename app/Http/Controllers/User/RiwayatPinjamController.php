<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatPinjamController extends Controller
{
    public function index()
    {
        // Ambil semua peminjaman user saat ini, beserta relasi alat
        $peminjaman = Peminjaman::with(['buku', 'pengembalian'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.riwayat', compact('peminjaman'));
    }
}
