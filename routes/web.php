<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\Pasien\RiwayatController;
use App\Http\Controllers\Pasien\PembayaranController as PasienPembayaranController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile & Notifikasi Routes (semua role yang sudah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{id}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.markAsRead');
    Route::post('/notifikasi/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('notifikasi.markAllAsRead');

    // API Antrian Real-Time (polling)
    Route::get('/api/antrian', [AntrianController::class, 'getAntrian'])->name('api.antrian');
    Route::get('/api/antrian/saya', [AntrianController::class, 'getAntrianPasien'])->name('api.antrian.saya');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::resource('polis', AdminPoliController::class);
    Route::resource('dokter', DokterController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('obat', ObatController::class);

    Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('admin.pembayaran.index');
    Route::get('/pembayaran/{id}', [AdminPembayaranController::class, 'show'])->name('admin.pembayaran.show');
    Route::patch('/pembayaran/{id}/confirm', [AdminPembayaranController::class, 'confirm'])->name('admin.pembayaran.confirm');

    // Export Excel & PDF (Admin)
    Route::get('/export/dokter', [ExportController::class, 'dokter'])->name('export.dokter');
    Route::get('/export/dokter/pdf', [ExportController::class, 'dokterPdf'])->name('export.dokter.pdf');
    Route::get('/export/pasien', [ExportController::class, 'pasien'])->name('export.pasien');
    Route::get('/export/pasien/pdf', [ExportController::class, 'pasienPdf'])->name('export.pasien.pdf');
    Route::get('/export/obat', [ExportController::class, 'obat'])->name('export.obat');
    Route::get('/export/obat/pdf', [ExportController::class, 'obatPdf'])->name('export.obat.pdf');
    Route::get('/export/polis', [ExportController::class, 'polis'])->name('export.polis');
    Route::get('/export/polis/pdf', [ExportController::class, 'polisPdf'])->name('export.polis.pdf');
    Route::get('/export/pembayaran', [ExportController::class, 'adminPembayaran'])->name('export.pembayaran');
    Route::get('/export/pembayaran/pdf', [ExportController::class, 'adminPembayaranPdf'])->name('export.pembayaran.pdf');
});

// Dokter Routes
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');

    Route::resource('jadwal-periksa', JadwalPeriksaController::class);

    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])
        ->name('periksa-pasien.index');

    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])
        ->name('periksa-pasien.store');

    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])
        ->name('periksa-pasien.create');

    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])
        ->name('riwayat-pasien.index');

    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])
        ->name('riwayat-pasien.show');

    // Export Excel & PDF (Dokter)
    Route::get('/export/jadwal-periksa', [ExportController::class, 'jadwalPeriksa'])->name('export.jadwal-periksa');
    Route::get('/export/jadwal-periksa/pdf', [ExportController::class, 'jadwalPeriksaPdf'])->name('export.jadwal-periksa.pdf');
    Route::get('/export/periksa-pasien', [ExportController::class, 'periksaPasien'])->name('export.periksa-pasien');
    Route::get('/export/periksa-pasien/pdf', [ExportController::class, 'periksaPasienPdf'])->name('export.periksa-pasien.pdf');
    Route::get('/export/riwayat-pasien', [ExportController::class, 'riwayatPasien'])->name('export.riwayat-pasien');
    Route::get('/export/riwayat-pasien/pdf', [ExportController::class, 'riwayatPasienPdf'])->name('export.riwayat-pasien.pdf');
    Route::get('/export/riwayat-pasien/{id}/pdf', [ExportController::class, 'riwayatPasienDetailPdf'])->name('export.riwayat-pasien.detail.pdf');
});

// Pasien Routes
Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', function () {
        return view('pasien.dashboard');
    })->name('pasien.dashboard');

    Route::get('/daftar', [PoliController::class, 'get'])->name('pasien.daftar');
    Route::post('/daftar', [PoliController::class, 'submit'])->name('pasien.daftar.submit');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('pasien.riwayat.index');
    Route::get('/riwayat/{id}', [RiwayatController::class, 'show'])->name('pasien.riwayat.show');

    Route::get('/pembayaran', [PasienPembayaranController::class, 'index'])->name('pasien.pembayaran.index');
    Route::post('/pembayaran/{id}/upload', [PasienPembayaranController::class, 'upload'])->name('pasien.pembayaran.upload');

    // Export Excel & PDF (Pasien)
    Route::get('/export/riwayat', [ExportController::class, 'pasienRiwayat'])->name('pasien.export.riwayat');
    Route::get('/export/riwayat/pdf', [ExportController::class, 'pasienRiwayatPdf'])->name('pasien.export.riwayat.pdf');
    Route::get('/export/riwayat/{id}/pdf', [ExportController::class, 'pasienRiwayatDetailPdf'])->name('pasien.export.riwayat.detail.pdf');
    Route::get('/export/pembayaran', [ExportController::class, 'pasienPembayaran'])->name('pasien.export.pembayaran');
    Route::get('/export/pembayaran/pdf', [ExportController::class, 'pasienPembayaranPdf'])->name('pasien.export.pembayaran.pdf');
});