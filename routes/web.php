<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PilihanKamarController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SurveiController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminRoomController;
use App\Http\Controllers\Admin\AdminTenantController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminSettingController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pilihan-kamar', [PilihanKamarController::class, 'index'])->name('pilihan.kamar');
Route::get('/detail-kamar/{id}', [RoomController::class, 'detailKamar'])->name('detail.kamar');
Route::get('/bantuan', [HomeController::class, 'bantuan'])->name('bantuan');

// Jadwalkan Survei - publik (setara survei.php di native)
Route::get('/survei', [SurveiController::class, 'create'])->name('survei.create');
Route::post('/survei', [SurveiController::class, 'store'])->name('survei.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/pesan-kamar/{id}', [RoomController::class, 'pesanKamar'])->name('pesan-kamar');
    Route::post('/pesan-kamar', [RoomController::class, 'storePesanan'])->name('pesan-kamar.store');
    Route::get('/profil', [ProfileController::class, 'editProfil'])->name('profil');
    Route::get('/jadwal-survei', [ProfileController::class, 'jadwalSurvei'])->name('jadwal-survei');
    Route::get('/verifikasi-identitas', [ProfileController::class, 'verifikasiIdentitas'])->name('verifikasi-identitas');
    Route::get('/status-sewa', [ProfileController::class, 'statusSewa'])->name('status-sewa');
    Route::get('/tagihan', [ProfileController::class, 'tagihan'])->name('tagihan');
});

// Route Kuitansi (Bisa diakses dari scan QR tanpa login)
Route::get('/kuitansi/verify/{token}', [ProfileController::class, 'verifyKuitansi'])->name('kuitansi.verify');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/kamar', [AdminRoomController::class, 'index'])->name('admin.kamar');
    Route::get('/kamar/tambah', [AdminRoomController::class, 'create'])->name('admin.kamar.create');
    Route::post('/kamar', [AdminRoomController::class, 'store'])->name('admin.kamar.store');
    Route::get('/kamar/{id}/edit', [AdminRoomController::class, 'edit'])->name('admin.kamar.edit');
    Route::put('/kamar/{id}', [AdminRoomController::class, 'update'])->name('admin.kamar.update');
    Route::delete('/kamar/{id}/hapus', [AdminRoomController::class, 'destroy'])->name('admin.kamar.destroy');

    Route::get('/penghuni', [AdminTenantController::class, 'index'])->name('admin.penghuni');
    Route::get('/penghuni/tambah', [AdminTenantController::class, 'create'])->name('admin.penghuni.create');
    Route::post('/penghuni', [AdminTenantController::class, 'store'])->name('admin.penghuni.store');
    Route::get('/penghuni/{id}/edit', [AdminTenantController::class, 'edit'])->name('admin.penghuni.edit');
    Route::put('/penghuni/{id}', [AdminTenantController::class, 'update'])->name('admin.penghuni.update');
    Route::delete('/penghuni/{id}/hapus', [AdminTenantController::class, 'destroy'])->name('admin.penghuni.destroy');

    Route::get('/pemesanan', [AdminBookingController::class, 'index'])->name('admin.pemesanan');
    Route::get('/pemesanan/{id}', [AdminBookingController::class, 'show'])->name('admin.pemesanan.show');
    Route::post('/pemesanan/{id}/terima', [AdminBookingController::class, 'accept'])->name('admin.pemesanan.accept');
    Route::post('/pemesanan/{id}/tolak', [AdminBookingController::class, 'reject'])->name('admin.pemesanan.reject');
    Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('admin.pembayaran');
    Route::get('/pengaturan', [AdminSettingController::class, 'index'])->name('admin.pengaturan');
    Route::post('/pengaturan', [AdminSettingController::class, 'update'])->name('admin.pengaturan.update');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/auth/google', [AuthController::class, 'googleLogin']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
