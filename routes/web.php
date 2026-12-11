<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TrainingMaterialController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/login-cepat/{role}', [AuthController::class, 'quickLogin'])->name('login.quick');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/keluar', [AuthController::class, 'logout'])->name('logout.get');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ubah-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/ubah-password', [AuthController::class, 'updatePassword'])->name('password.update');

    // Kegiatan Pelatihan & Rencana Bahan (mengikuti matriks izin training_materials)
    Route::prefix('kegiatan-bahan')->name('training-materials.')->middleware('perm:training_materials')->group(function () {
        Route::get('/', [TrainingMaterialController::class, 'index'])->name('index');
        Route::get('/detail/{code}', [TrainingMaterialController::class, 'show'])->name('show');
        Route::delete('/detail/{code}', [TrainingMaterialController::class, 'destroyActivity'])->name('destroy-activity');
        Route::delete('/item/{material}', [TrainingMaterialController::class, 'destroyMaterial'])->name('destroy-material');
        Route::post('/rencana', [TrainingMaterialController::class, 'storePlan'])->name('store-plan');
        Route::post('/sisa', [TrainingMaterialController::class, 'storeRemaining'])->name('store-remaining');
        Route::get('/kartu-kegiatan/{code?}', [TrainingMaterialController::class, 'cardActivity'])->name('card-activity');
        Route::get('/kartu-barang/{code?}', [TrainingMaterialController::class, 'cardItem'])->name('card-item');
    });

    // Permintaan Barang (mengikuti matriks izin requests)
    Route::prefix('permintaan')->name('requests.')->middleware('perm:requests')->group(function () {
        Route::get('/', [RequestController::class, 'index'])->name('index');
        Route::get('/buat', [RequestController::class, 'create'])->name('create');
        Route::post('/', [RequestController::class, 'store'])->name('store');
        Route::get('/{code}', [RequestController::class, 'show'])->name('show');
        Route::post('/{code}/submit', [RequestController::class, 'submit'])->name('submit');
        Route::post('/{code}/cancel', [RequestController::class, 'cancel'])->middleware('perm:issues')->name('cancel');
        Route::delete('/{code}', [RequestController::class, 'destroy'])->name('destroy');
    });

    // Data Master (mengikuti matriks izin master)
    Route::prefix('master')->name('master.')->middleware('perm:master')->group(function () {
        Route::get('/barang', [MasterDataController::class, 'items'])->name('items');
        Route::post('/barang', [MasterDataController::class, 'storeItem'])->name('items.store');
        Route::put('/barang/{item}', [MasterDataController::class, 'updateItem'])->name('items.update');
        Route::patch('/barang/{item}/toggle', [MasterDataController::class, 'toggleItem'])->name('items.toggle');

        Route::get('/kategori-satuan', [MasterDataController::class, 'categoriesUnits'])->name('categories-units');
        Route::post('/kategori', [MasterDataController::class, 'storeCategory'])->name('categories.store');
        Route::put('/kategori/{category}', [MasterDataController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/kategori/{category}', [MasterDataController::class, 'destroyCategory'])->name('categories.destroy');
        Route::post('/satuan', [MasterDataController::class, 'storeUnit'])->name('units.store');
        Route::put('/satuan/{unit}', [MasterDataController::class, 'updateUnit'])->name('units.update');
        Route::delete('/satuan/{unit}', [MasterDataController::class, 'destroyUnit'])->name('units.destroy');

        Route::get('/penyedia', [MasterDataController::class, 'suppliers'])->name('suppliers');
        Route::post('/penyedia', [MasterDataController::class, 'storeSupplier'])->name('suppliers.store');
        Route::put('/penyedia/{supplier}', [MasterDataController::class, 'updateSupplier'])->name('suppliers.update');
        Route::delete('/penyedia/{supplier}', [MasterDataController::class, 'destroySupplier'])->name('suppliers.destroy');

        Route::get('/pegawai', [MasterDataController::class, 'employees'])->name('employees');
        Route::post('/pegawai', [MasterDataController::class, 'storeEmployee'])->name('employees.store');
        Route::put('/pegawai/{employee}', [MasterDataController::class, 'updateEmployee'])->name('employees.update');
        Route::delete('/pegawai/{employee}', [MasterDataController::class, 'destroyEmployee'])->name('employees.destroy');
    });

    // Barang Masuk (mengikuti matriks izin receipts)
    Route::prefix('penerimaan')->name('receipts.')->middleware('perm:receipts')->group(function () {
        Route::get('/', [ReceiptController::class, 'index'])->name('index');
        Route::get('/buat', [ReceiptController::class, 'create'])->name('create');
        Route::post('/', [ReceiptController::class, 'store'])->name('store');
        Route::get('/{code}', [ReceiptController::class, 'show'])->name('show');
        Route::post('/{code}/post', [ReceiptController::class, 'postDraft'])->name('post');
        Route::post('/{code}/koreksi', [ReceiptController::class, 'correct'])->name('correct');
        Route::delete('/{code}', [ReceiptController::class, 'destroy'])->name('destroy');
    });

    // Pengambilan & Berita Acara (mengikuti matriks izin issues)
    Route::prefix('pengambilan')->name('issues.')->middleware('perm:issues')->group(function () {
        Route::get('/', [IssueController::class, 'index'])->name('index');
        Route::get('/buat', [IssueController::class, 'create'])->name('create');
        Route::post('/', [IssueController::class, 'store'])->name('store');
        Route::get('/{code}', [IssueController::class, 'show'])->name('show');
    });

    // Stok, Dokumen & Laporan (mengikuti matriks izin documents_reports)
    Route::middleware('perm:documents_reports')->group(function () {
        Route::prefix('stok')->name('stocks.')->group(function () {
            Route::get('/', [StockController::class, 'index'])->name('index');
            Route::post('/saldo-awal', [StockController::class, 'storeOpeningBalance'])->name('opening');
            Route::post('/penyesuaian', [StockController::class, 'storeAdjustment'])->name('adjust');
            Route::get('/kartu-stok/{code?}', [StockController::class, 'card'])->name('card');
        });

        Route::prefix('dokumen')->name('documents.')->group(function () {
            Route::get('/', [DocumentController::class, 'index'])->name('index');
            Route::post('/upload', [DocumentController::class, 'upload'])->name('upload');
            Route::get('/{document}/unduh', [DocumentController::class, 'download'])->name('download');
            Route::delete('/{document}/berkas', [DocumentController::class, 'destroyFile'])->name('destroy-file');
        });

        Route::prefix('laporan')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/export', [ReportController::class, 'exportCsv'])->name('export');
        });
    });

    // Pengaturan Akun, Hak Akses & Audit Trail (mengikuti matriks izin admin)
    Route::middleware('perm:admin')->group(function () {
        Route::get('/pengguna-hak-akses', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/pengguna-hak-akses/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::put('/pengguna-hak-akses/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/pengguna-hak-akses/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
        Route::post('/pengguna-hak-akses/users/{user}/reset-password', [AdminController::class, 'resetPassword'])->name('admin.users.reset');
        Route::post('/pengguna-hak-akses/permissions', [AdminController::class, 'savePermissions'])->name('admin.permissions.save');
        Route::get('/audit-trail', [AdminController::class, 'auditLogs'])->name('admin.audit-logs');
    });
});
