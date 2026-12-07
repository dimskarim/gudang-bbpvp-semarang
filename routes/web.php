<?php

use App\Http\Controllers\FrontendPreviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Preview submit sementara sebelum modul autentikasi database dibuat
Route::post('/login', function (Request $request) {
    $username = strtolower(trim((string) $request->input('username', '')));

    $role = match (true) {
        str_contains($username, 'super') => 'super_admin',
        str_contains($username, 'panitia') => 'panitia',
        default => 'admin_gudang',
    };

    return redirect()->route('dashboard', ['role' => $role]);
})->name('login.preview');

Route::controller(FrontendPreviewController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/ubah-password', 'changePassword')->name('password.change');

    // Master Data
    Route::prefix('master')->name('master.')->group(function () {
        Route::get('/barang', 'items')->name('items');
        Route::get('/kategori-satuan', 'categoriesUnits')->name('categories-units');
        Route::get('/penyedia', 'suppliers')->name('suppliers');
        Route::get('/pegawai', 'employees')->name('employees');
        Route::get('/lokasi-gudang', 'locations')->name('locations');
        Route::get('/kegiatan-pelatihan', 'activities')->name('activities');
    });

    // Penerimaan Barang
    Route::prefix('penerimaan')->name('receipts.')->group(function () {
        Route::get('/', 'receiptsIndex')->name('index');
        Route::get('/buat', 'receiptsCreate')->name('create');
        Route::get('/{code}', 'receiptsShow')->name('show');
    });

    // Kegiatan Pelatihan & Bahan
    Route::prefix('kegiatan-bahan')->name('training-materials.')->group(function () {
        Route::get('/', 'trainingMaterialsIndex')->name('index');
        Route::get('/kartu-kegiatan/{code?}', 'trainingMaterialsActivityCard')->name('card-activity');
        Route::get('/kartu-barang/{code?}', 'trainingMaterialsItemCard')->name('card-item');
    });

    // Permintaan Barang
    Route::prefix('permintaan')->name('requests.')->group(function () {
        Route::get('/', 'requestsIndex')->name('index');
        Route::get('/buat', 'requestsCreate')->name('create');
        Route::get('/{code}', 'requestsShow')->name('show');
    });

    // Pengambilan Barang
    Route::prefix('pengambilan')->name('issues.')->group(function () {
        Route::get('/', 'issuesIndex')->name('index');
        Route::get('/buat', 'issuesCreate')->name('create');
        Route::get('/{code}', 'issuesShow')->name('show');
    });

    // Manajemen Stok
    Route::prefix('stok')->name('stocks.')->group(function () {
        Route::get('/', 'stocksIndex')->name('index');
        Route::get('/kartu-stok/{code?}', 'stocksCard')->name('card');
    });

    // Dokumen & Checklist Administrasi
    Route::get('/dokumen', 'documentsIndex')->name('documents.index');

    // Laporan
    Route::get('/laporan', 'reportsIndex')->name('reports.index');

    // Sistem (Super Admin)
    Route::get('/pengguna-hak-akses', 'usersIndex')->name('admin.users');
    Route::get('/audit-trail', 'auditLogsIndex')->name('admin.audit-logs');
});
