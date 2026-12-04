<?php

use App\Http\Controllers\Admin\DokumentasiController;
use App\Http\Controllers\Admin\PiketToiletController;
use App\Http\Controllers\Admin\RekapKehadiranController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Petugas\DataSampahController;
use App\Http\Controllers\Petugas\DokumentasiController as PetugasDokumentasiController;
use App\Http\Controllers\Petugas\KokurikulerController;
use App\Http\Controllers\Petugas\PiketToiletController as PetugasPiketToiletController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function (DataSampahController $dataSampahController) {
        $data = $dataSampahController->index(request())->getData();

        return view('admin.dashboard', $data);
    })->name('dashboard');

    Route::get('/kehadiran', [RekapKehadiranController::class, 'index'])->name('kehadiran.index');
    Route::patch('/kehadiran/{id}/konfirmasi', [RekapKehadiranController::class, 'toggleKonfirmasi'])->name('kehadiran.konfirmasi');
    Route::get('/kehadiran/export', [RekapKehadiranController::class, 'export'])->name('kehadiran.export');

    Route::get('/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi.index');
    Route::post('/dokumentasi', [DokumentasiController::class, 'store'])->name('dokumentasi.store');
    Route::put('/dokumentasi/{id}', [DokumentasiController::class, 'update'])->name('dokumentasi.update');
    Route::delete('/dokumentasi/{id}', [DokumentasiController::class, 'destroy'])->name('dokumentasi.destroy');

    Route::get('/piket-toilet', [PiketToiletController::class, 'index'])->name('piket.index');
    Route::patch('/piket-toilet/{id}/status', [PiketToiletController::class, 'updateStatus'])->name('piket.status');
    Route::get('/piket-toilet/export', [PiketToiletController::class, 'export'])->name('piket.export');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/import', [AdminUserController::class, 'import'])->name('users.import');
    Route::get('/users/template', [AdminUserController::class, 'downloadTemplate'])->name('users.template');
    Route::get('/users/export', [AdminUserController::class, 'export'])->name('users.export');
    Route::patch('/users/{id}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/', fn () => redirect()->route('petugas.sampah.index'))->name('dashboard');

    Route::get('/sampah', [DataSampahController::class, 'index'])->name('sampah.index');
    Route::post('/sampah', [DataSampahController::class, 'store'])->name('sampah.store');
    Route::put('/sampah/{id}', [DataSampahController::class, 'update'])->name('sampah.update');
    Route::delete('/sampah/{id}', [DataSampahController::class, 'destroy'])->name('sampah.destroy');

    Route::get('/kehadiran', [KokurikulerController::class, 'index'])->name('kehadiran.index');
    Route::post('/kehadiran', [KokurikulerController::class, 'storeKebersihan'])->name('kehadiran.store');
    Route::put('/kehadiran/{id}', [KokurikulerController::class, 'updateKebersihan'])->name('kehadiran.update');
    Route::delete('/kehadiran/{id}', [KokurikulerController::class, 'destroyKebersihan'])->name('kehadiran.destroy');
    Route::patch('/kehadiran/{id}/konfirmasi', [KokurikulerController::class, 'toggleKonfirmasi'])->name('kehadiran.konfirmasi');

    Route::post('/jaga-piket', [KokurikulerController::class, 'storeJagaPiket'])->name('jagapiket.store');
    Route::put('/jaga-piket/{id}', [KokurikulerController::class, 'updateJagaPiket'])->name('jagapiket.update');
    Route::delete('/jaga-piket/{id}', [KokurikulerController::class, 'destroyJagaPiket'])->name('jagapiket.destroy');

    Route::get('/dokumentasi', [PetugasDokumentasiController::class, 'index'])->name('dokumentasi.index');

    Route::get('/piket-toilet', [PetugasPiketToiletController::class, 'index'])->name('piket.index');
    Route::post('/piket-toilet', [PetugasPiketToiletController::class, 'storePiket'])->name('piket.store');
    Route::put('/piket-toilet/{id}', [PetugasPiketToiletController::class, 'updatePiket'])->name('piket.update');
    Route::patch('/piket-toilet/{id}', [PetugasPiketToiletController::class, 'updatePiket'])->name('piket.patch');
    Route::delete('/piket-toilet/{id}', [PetugasPiketToiletController::class, 'destroy'])->name('piket.destroy');

    Route::post('/inventaris', [PetugasPiketToiletController::class, 'storeInventaris'])->name('inventaris.store');
    Route::put('/inventaris/{id}', [PetugasPiketToiletController::class, 'updateInventaris'])->name('inventaris.update');
    Route::delete('/inventaris/{id}', [PetugasPiketToiletController::class, 'destroyInventaris'])->name('inventaris.destroy');
});
