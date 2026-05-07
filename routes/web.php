<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\WaNotificationController;
use App\Http\Controllers\HutangController;
use App\Http\Controllers\HutangRecapController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OpnameController;
use App\Http\Controllers\ActivityLogController;

// Jalur Login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Jalur Dashboard (Semua yang login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Jalur Profil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Jalur Admin Gudang & Super Admin
Route::middleware(['auth', 'admin_gudang'])->group(function () {
    // Jalur Pengaturan
    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');

    // Jalur Stok Masuk
    Route::get('/stok-masuk/tambah', [StokMasukController::class, 'create'])->name('stok-masuk.create');
    Route::post('/stok-masuk/simpan', [StokMasukController::class, 'store'])->name('stok-masuk.store');
    Route::get('/stok-masuk/sukses/{stokMasuk}', [StokMasukController::class, 'success'])->name('stok-masuk.success');

    // Jalur Stok Keluar (FEFO)
    Route::get('/stok-keluar/create', [StokKeluarController::class, 'create'])->name('stok-keluar.create');
    Route::get('/stok-keluar/preview', [StokKeluarController::class, 'previewBatch'])->name('stok-keluar.preview');
    Route::post('/stok-keluar', [StokKeluarController::class, 'store'])->name('stok-keluar.store');
    Route::get('/stok-keluar/sukses', [StokKeluarController::class, 'success'])->name('stok-keluar.success');

    // Jalur Kelola Data Petani
    Route::get('/petani', [PetaniController::class, 'index'])->name('petani.index');
    Route::get('/petani/tambah', [PetaniController::class, 'create'])->name('petani.create');
    Route::post('/petani/simpan', [PetaniController::class, 'store'])->name('petani.store');
    Route::get('/petani/{id}/hapus', [PetaniController::class, 'confirmDelete'])->name('petani.confirm-delete');
    Route::delete('/petani/{id}', [PetaniController::class, 'destroy'])->name('petani.destroy');
    Route::get('/petani/{id}/reset-password', [PetaniController::class, 'confirmReset'])->name('petani.confirm-reset');
    Route::post('/petani/{id}/reset-password', [PetaniController::class, 'resetPassword'])->name('petani.reset-password');

    // Jalur Kelola Data Barang
    Route::resource('barang', BarangController::class);

    // Jalur Data Transaksi
    Route::get('/transaksi', [App\Http\Controllers\TransactionController::class, 'index'])->name('transactions.index');

    // Jalur Keuangan (Admin)
    Route::get('/hutang', [HutangRecapController::class, 'index'])->name('hutang.index');
    Route::get('/hutang/export', [App\Http\Controllers\LaporanController::class, 'exportHutang'])->name('hutang.export');
    Route::post('/hutang/bayar', [HutangController::class, 'pay'])->name('hutang.pay');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/export', [App\Http\Controllers\LaporanController::class, 'exportPembayaran'])->name('pembayaran.export');

    // Jalur Opname (Stock Adjustment)
    Route::get('/opname', [OpnameController::class, 'index'])->name('opname.index');
    Route::get('/opname/{stokMasuk}/edit', [OpnameController::class, 'edit'])->name('opname.edit');
    Route::post('/opname/{stokMasuk}', [OpnameController::class, 'update'])->name('opname.update');
    Route::delete('/opname/{stokMasuk}', [OpnameController::class, 'destroy'])->name('opname.destroy');
    Route::delete('/opname/revert/{id}', [OpnameController::class, 'revertAdjustment'])->name('opname.revert');

    Route::get('/send-wa-alert', [WaNotificationController::class, 'sendAlertToAdmin'])->name('wa.alert');
});

// Jalur Petani
Route::middleware(['auth', 'petani'])->group(function () {
    // Petani specific routes
    Route::get('/laporan-setoran', [App\Http\Controllers\PetaniReportController::class, 'setoran'])->name('petani.setoran');
    Route::get('/riwayat-keuangan', [App\Http\Controllers\PetaniReportController::class, 'riwayatHutang'])->name('petani.riwayat-hutang');
    
    Route::post('/hutang/approve/{id}', [HutangController::class, 'approve'])->name('hutang.approve');
    Route::post('/hutang/dispute/{id}', [HutangController::class, 'dispute'])->name('hutang.dispute');
    Route::post('/hutang/batch-approve', [HutangController::class, 'batchApprove'])->name('hutang.batch-approve');
});

// Jalur Super Admin Only
Route::middleware(['auth', 'super_admin'])->group(function () {
    Route::get('/admin/users', [App\Http\Controllers\AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/tambah', [App\Http\Controllers\AdminUserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users/simpan', [App\Http\Controllers\AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/hapus', [App\Http\Controllers\AdminUserController::class, 'confirmDelete'])->name('admin.users.confirm-delete');
    Route::delete('/admin/users/{user}', [App\Http\Controllers\AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/admin/users/{user}/reset-password', [App\Http\Controllers\AdminUserController::class, 'confirmReset'])->name('admin.users.confirm-reset');
    Route::post('/admin/users/{user}/reset-password', [App\Http\Controllers\AdminUserController::class, 'resetPassword'])->name('admin.users.reset-password');

    // Jalur Audit Log
    Route::get('/admin/logs', [ActivityLogController::class, 'index'])->name('admin.logs.index');
    Route::get('/admin/logs/{activity}', [ActivityLogController::class, 'show'])->name('admin.logs.show');
});