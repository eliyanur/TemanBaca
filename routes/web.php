<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\DataBukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PeminjamanBukuController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\PeminjamanController;
use App\Http\Controllers\User\BagianDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\DashboardUserController;
use App\Http\Controllers\User\RiwayatPinjamController;
use App\Http\Controllers\Admin\DashboardController;

/* ================= LANDING ================= */
Route::get('/', function () {
    return view('welcome');
});

/* ================= DASHBOARD (AUTO ROLE) ================= */
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware('auth')->name('dashboard');

/* ================= ADMIN ================= */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
    Route::resource('users', AkunController::class);
    Route::resource('buku', DataBukuController::class);
     // KATEGORI
        Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');
        // form tambah kategori
    Route::get('/kategori/create', [KategoriController::class, 'create'])
        ->name('kategori.create');

    // simpan data kategori
    Route::post('/kategori/store', [KategoriController::class, 'store'])
        ->name('kategori.store');

    // form edit kategori
    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])
        ->name('kategori.edit');

    // update kategori
    Route::put('/kategori/{id}/update', [KategoriController::class, 'update'])
        ->name('kategori.update');

    // hapus kategori
    Route::delete('/kategori/{id}/delete', [KategoriController::class, 'destroy'])
        ->name('kategori.destroy');

           // list peminjaman
        Route::get('/peminjaman', [PeminjamanBukuController::class, 'index'])
            ->name('peminjaman.index');

        // detail (optional)
        Route::get('/peminjaman/{id}', [PeminjamanBukuController::class, 'show'])
            ->name('peminjaman.show');

        // approve
        Route::post('/peminjaman/{id}/setujui', [PeminjamanBukuController::class, 'setujui'])
            ->name('peminjaman.setujui');

        Route::post('/peminjaman/{id}/tolak', [PeminjamanBukuController::class, 'tolak'])
        ->name('peminjaman.tolak');

        // reject
       Route::post('/peminjaman/kembalikan/{id}', [PengembalianController::class, 'store'])
            ->name('admin.peminjaman.kembalikan');

        Route::post('/user/{id}/block', [UserController::class, 'block'])
            ->name('user.block');

        Route::post('/user/{id}/unblock', [UserController::class, 'unblock'])
            ->name('user.unblock');

});

/* ================= USER ================= */
Route::get('/user/dashboard', [BagianDashboardController::class, 'index'])
    ->middleware(['auth', 'role:user'])
    ->name('user.dashboard');
Route::get('/peminjaman', [PeminjamanController::class, 'index'])
    ->name('user.peminjaman');
Route::get('/buku/{id}/detail', [DataBukuController::class, 'detail'])
    ->name('user.detail');
Route::get('/riwayat', [RiwayatPinjamController::class, 'index'])
    ->name('user.riwayat');
Route::post('/peminjaman', [PeminjamanController::class, 'store'])
    ->name('peminjaman.store');

/* ================= PROFILE ================= */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';