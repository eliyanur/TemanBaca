<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{

public function index()
{
    $total = Peminjaman::count();
    $menunggu = Peminjaman::where('status', 'pending')->count();
    $disetujui = Peminjaman::where('status', 'disetujui')->count();
    $selesai = Peminjaman::where('status', 'dikembalikan')->count();

    // 🔥 STATISTIK BULANAN
    $monthly = Peminjaman::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->pluck('total', 'bulan');

    $latest = Peminjaman::with('user')
        ->latest()
        ->take(5)
        ->get();

    return view('admin.dashboard', compact(
        'total',
        'menunggu',
        'disetujui',
        'selesai',
        'latest',
        'monthly'
    ));
}
}