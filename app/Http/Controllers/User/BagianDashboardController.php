<?php

namespace App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BagianDashboardController extends Controller
{
     public function index()
    {
        $userId = Auth::id();

        $dipinjam = Peminjaman::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->count();

        $telat = Peminjaman::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->whereDate('tanggal_kembali', '<', Carbon::today())
            ->count();

        $menunggu = Peminjaman::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        return view('user.dashboard', compact('dipinjam', 'telat', 'menunggu'));
    }
}
