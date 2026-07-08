<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BukuController as AdminBukuController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\BukuControllers as UserBukuController;
use App\Http\Controllers\PeminjamanControllers as UserPeminjamanController;
use App\Http\Controllers\UserController;

// 1. HALAMAN PUBLIK (Bisa diakses siapa saja)
Route::get('/', function () {
    return view('index');
})->name('landing');
Route::get('/', [LandingController::class, 'index'])->name('landing');


// 2. ROUTE AUTENTIKASI (Login, Register, Logout)
require __DIR__ . '/auth.php';

// 3. ROUTE PROFIL UMUM (Bisa diakses Admin maupun User yang login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
// 4. KHUSUS ADMIN (Hanya bisa diakses jika login & role == 'admin')
// =========================================================================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard Admin
    Route::get('/', [AdminUserController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/profil', fn() => view('admin.profil'))->name('admin.profil');

    // Manajemen User
    Route::get('/user', [AdminUserController::class, 'index'])->name('admin.user');
    Route::post('/user/store', [AdminUserController::class, 'store'])->name('tambah.user');
    Route::post('/user/edit', [AdminUserController::class, 'update'])->name('edit.user');
    Route::post('/user/hapus', [AdminUserController::class, 'destroy'])->name('hapus.user');

    // Manajemen Buku
    Route::get('/buku', [AdminBukuController::class, 'index'])->name('admin.buku');
    Route::post('/buku', [AdminBukuController::class, 'store'])->name('buku.store');
    Route::put('/buku/update', [AdminBukuController::class, 'update'])->name('buku.update');
    Route::post('/buku/delete', [AdminBukuController::class, 'destroy'])->name('buku.delete');

    // Manajemen Kategori
    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('admin.kategori');
    Route::post('/kategori', [AdminKategoriController::class, 'create'])->name('tambah.kategori');
    Route::post('/kategori/update', [AdminKategoriController::class, 'update'])->name('update.kategori');
    Route::post('/kategori/hapus', [AdminKategoriController::class, 'destroy'])->name('delete.kategori');

    // Manajemen Peminjaman & Export
    Route::get('/peminjaman', [AdminPeminjamanController::class, 'index'])->name('admin.peminjaman');
    Route::post('/peminjaman', [AdminPeminjamanController::class, 'store'])->name('admin.peminjaman.store');
    Route::put('/peminjaman/{id}', [AdminPeminjamanController::class, 'update'])->name('admin.peminjaman.update');
    Route::delete('/peminjaman/{id}', [AdminPeminjamanController::class, 'destroy'])->name('admin.peminjaman.destroy');
    
    Route::get('/peminjaman/export/excel', [AdminPeminjamanController::class, 'exportExcel'])->name('admin.peminjaman.export.excel');
    Route::get('/peminjaman/export/pdf', [AdminPeminjamanController::class, 'exportPdf'])->name('admin.peminjaman.export.pdf');
});

// =========================================================================
// 5. KHUSUS USER / ANGGOTA (Hanya bisa diakses jika login & role == 'anggota')
// =========================================================================
// Catatan: Jika di database kolom role isinya 'user', ganti 'role:anggota' menjadi 'role:user'
Route::middleware(['auth', 'role:anggota'])->group(function () {
    // Dashboard & Profil User
    Route::get('/user', [UserController::class, 'index_anggota'])->name('user.dashboard');
    Route::get('/profil', fn() => view('user.profil'))->name('user.profil');
    Route::post('/profil/update', [UserController::class, 'updateProfil'])->name('user.profil.update');

    // Katalog & Peminjaman Buku
    Route::get('/buku', [UserBukuController::class, 'index'])->name('user.buku');
    Route::get('/detail/{id_buku}', [UserBukuController::class, 'detail'])->name('user.detail');
    Route::post('/user/buku/{buku}/pinjam', [UserBukuController::class, 'pinjam'])->name('user.buku.pinjam');
    
    // Riwayat Peminjaman
    Route::get('/riwayat', [UserPeminjamanController::class, 'riwayat'])->name('user.riwayat');
});