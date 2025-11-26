<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\DaftarLaporanController;
use App\Http\Controllers\DaftarAdminController;
use App\Http\Controllers\ManajemenController;
use App\Http\Controllers\PemeliharaanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Middleware\user;
use App\Http\Middleware\admin;
use App\Models\pemeliharaan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.index');

        } elseif (Auth::user()->role === 'user') {
            return redirect()->route('user.beranda');
        }
    }
    return redirect('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/user/daftar_perangkat', [ManajemenController::class, 'user'])->name('user.daftar_perangkat');
    Route::get('/user/laporan', [DaftarLaporanController::class, 'user'])->name('user.laporan');
    Route::get('/user/beranda', [UserController::class, 'beranda'])->name('user.beranda');

    Route::post('/user/laporan', [DaftarLaporanController::class, 'store'])->name('user.laporan.store');
    Route::get('/user/laporan/{slug}', [DaftarLaporanController::class, 'show'])->name('user.laporan.detail');

    Route::get('/user/dashboard/manajemens-data', [UserDashboardController::class, 'getManajemensData'])->name('user.dashboard.manajemens.data');
    Route::get('/user/dashboard/total-aset-data', [UserDashboardController::class, 'getTotalAsetData'])->name('user.dashboard.total-aset.data');
    Route::get('/user/dashboard/laporan-data', [UserDashboardController::class, 'getLaporanData'])->name('user.dashboard.laporan.data');

});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [adminController::class, 'index'])->name('admin.index');
    Route::get('/admin/tambah_admin', [\App\Http\Controllers\DaftarAdminController::class, 'admin'])->name('admin.tambah_admin');
    Route::get('/admin/pemeliharaan', [\App\Http\Controllers\PemeliharaanController::class, 'admin'])->name('admin.pemeliharaan');
    Route::get('/admin/daftar_laporan', [\App\Http\Controllers\DaftarLaporanController::class, 'admin'])->name('admin.daftar_laporan');
    Route::get('/admin/manajemen', [\App\Http\Controllers\ManajemenController::class, 'admin'])->name('admin.manajemen');

    Route::get('/admin/manajemen', [\App\Http\Controllers\ManajemenController::class, 'admin'])->name('admin.manajemen');
    Route::post('/admin/manajemen', [\App\Http\Controllers\ManajemenController::class, 'store'])->name('admin.manajemen.store');
    Route::get('/admin/manajemen/{slug}/edit', [\App\Http\Controllers\ManajemenController::class, 'edit'])->name('admin.manajemen.edit');
    Route::put('/admin/manajemen/{id}/update', [\App\Http\Controllers\ManajemenController::class, 'update'])->name('admin.manajemen.update');
    Route::delete('/admin/manajemen/{id}/delete', [\App\Http\Controllers\ManajemenController::class, 'destroy'])->name('admin.manajemen.delete');

    Route::controller(PemeliharaanController::class)->group(function () {
        Route::get('/admin/pemeliharaan',  'admin')->name('admin.pemeliharaan');
        Route::post('/admin/pemeliharaan',  'store')->name('admin.pemeliharaan.store');
        Route::get('/admin/pemeliharaan/{slug}/edit',  'edit')->name('admin.pemeliharaan.edit');
        Route::put('/admin/pemeliharaan/{id}/update',  'update')->name('admin.pemeliharaan.update');
        Route::delete('/admin/pemeliharaan/{id}/delete',  'destroy')->name('admin.pemeliharaan.delete');
    });

    Route::controller(DaftarLaporanController::class)->group(function () {
        Route::get('/daftar_laporan/{slug}', 'show')->name('admin.laporan.show');
        Route::get('/daftar_laporan/{slug}/edit', 'edit')->name('admin.laporan.edit');
        Route::put('/daftar_laporan/{id}', 'update')->name('admin.laporan.update');
        Route::delete('/daftar_laporan/{id}', 'destroy')->name('admin.laporan.delete');
    });

    Route::controller(DaftarAdminController::class)->group(function () {
        Route::post('/admin/tambah_admin', 'store')->name('admin.tambah_admin.store');
        Route::get('/admin/tambah_admin/{id}/edit', 'edit')->name('admin.tambah_admin.edit');
        Route::put('/admin/tambah_admin/{id}/update', 'update')->name('admin.tambah_admin.update');
        Route::delete('/admin/tambah_admin/{id}/delete', 'destroy')->name('admin.tambah_admin.delete');
    });

    Route::get('/admin/dashboard/laporan-data', [DashboardController::class, 'getLaporanData'])->name('dashboard.laporan.data');
    Route::get('/dashboard/total-aset-data', [DashboardController::class, 'getTotalAsetData'])->name('dashboard.total-aset.data');
    Route::get('/dashboard/laporan-data', [DashboardController::class, 'getLaporanData'])->name('dashboard.laporan.data');
    Route::get('/dashboard/manajemens-data', [DashboardController::class, 'getManajemensData'])->name('dashboard.manajemens.data');
    Route::get('/dashboard/laporan-data', [DashboardController::class, 'getLaporanData'])->name('dashboard.laporan.data');
    Route::get('/dashboard/manajemens-data', [DashboardController::class, 'getManajemensData'])->name('dashboard.manajemens.data');
    Route::get('/dashboard/perangkat-data', [DashboardController::class, 'getPerangkatData'])->name('dashboard.perangkat.data');
    Route::get('/dashboard/laporan-data', [DashboardController::class, 'getLaporanData'])->name('dashboard.laporan.data');

    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.index');
    Route::post('/admin/dashboard', [DashboardController::class, 'store'])->name('dashboard.aset.store');
    Route::put('/admin/dashboard/{id}', [DashboardController::class, 'update'])->name('dashboard.aset.update');
    Route::delete('/admin/dashboard/{id}', [DashboardController::class, 'destroy'])->name('dashboard.aset.destroy');

});



require __DIR__.'/auth.php';
