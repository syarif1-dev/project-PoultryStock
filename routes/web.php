
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    SupplierController,
    BahanBakuController,
    PenerimaanController,
    PenjualanController,
    ProduksiController,
    ProdukController,
    KondisiProdukController,
    LaporanController,
    RiwayatAktivitasController,
    UserController,
    PasswordResetController,
    PelangganController
};

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

// =========================
// LOGIN & PASSWORD
// =========================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'show'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
        ->name('password.update');
});

// =========================
// LOGOUT
// =========================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =========================
// AUTHENTICATED USERS
// =========================

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // =========================
    // ADMIN
    // =========================

    Route::middleware('role:admin')->group(function () {

        // Pelanggan
        Route::resource('pelanggan', PelangganController::class)
            ->except(['show']);

        // Supplier, Bahan Baku, dan Produk
        foreach ([
            ['suppliers', SupplierController::class],
            ['bahan-baku', BahanBakuController::class],
            ['produk', ProdukController::class],
        ] as [$path, $ctrl]) {

            $routeName = str_replace('-', '_', $path);

            Route::get("/$path", [$ctrl, 'index'])
                ->name("$routeName.index");

            Route::get("/$path/create", [$ctrl, 'create'])
                ->name("$routeName.create");

            Route::post("/$path", [$ctrl, 'store'])
                ->name("$routeName.store");

            Route::get("/$path/{item}/edit", [$ctrl, 'edit'])
                ->name("$routeName.edit");

            Route::put("/$path/{item}", [$ctrl, 'update'])
                ->name("$routeName.update");

            Route::delete("/$path/{item}", [$ctrl, 'destroy'])
                ->name("$routeName.destroy");
        }

        // Barang Keluar / Penjualan
        Route::get('/barang-keluar', [PenjualanController::class, 'index'])
            ->name('penjualan.index');

        Route::get('/barang-keluar/create', [PenjualanController::class, 'create'])
            ->name('penjualan.create');

        Route::post('/barang-keluar', [PenjualanController::class, 'store'])
            ->name('penjualan.store');

        // Manajemen User
        Route::resource('users', UserController::class)
            ->except(['show']);

        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])
            ->name('users.status');
    });

    // =========================
    // STAFF PRODUKSI
    // =========================

    Route::middleware('role:produksi')->group(function () {

        // Stok Bahan Baku (HANYA MELIHAT)
        Route::get('/stok-bahan-baku', [BahanBakuController::class, 'index'])
            ->name('staff.bahan_baku.index');

        // Data Produk (HANYA MELIHAT)
        Route::get('/staff/data-produk', [ProdukController::class, 'index'])
            ->name('staff.produk.index');

        // Barang Masuk / Penerimaan
        Route::get('/penerimaan', [PenerimaanController::class, 'index'])
            ->name('penerimaan.index');

        Route::get('/penerimaan/create', [PenerimaanController::class, 'create'])
            ->name('penerimaan.create');

        Route::post('/penerimaan', [PenerimaanController::class, 'store'])
            ->name('penerimaan.store');

        Route::post('/kematian-ayam', [PenerimaanController::class, 'kematian'])
            ->name('kematian.store');

        // Produksi
        Route::get('/produksi-data', [ProduksiController::class, 'index'])
            ->name('produksi-data.index');

        Route::get('/produksi-data/create', [ProduksiController::class, 'create'])
            ->name('produksi-data.create');

        Route::post('/produksi-data', [ProduksiController::class, 'store'])
            ->name('produksi-data.store');

        // Kondisi Produk
        Route::get('/kondisi-produk', [KondisiProdukController::class, 'index'])
            ->name('kondisi-produk.index');

        Route::get('/kondisi-produk/create', [KondisiProdukController::class, 'create'])
            ->name('kondisi-produk.create');

        Route::post('/kondisi-produk', [KondisiProdukController::class, 'store'])
            ->name('kondisi-produk.store');

        // Pengolahan Ulang
        Route::post('/pengolahan-ulang', [KondisiProdukController::class, 'reprocess'])
            ->name('pengolahan-ulang.store');
    });

    // =========================
    // OWNER
    // =========================

    Route::middleware('role:owner')->group(function () {

        // Data Produk (HANYA MELIHAT)
        Route::get('/owner/data-produk', [ProdukController::class, 'index'])
            ->name('owner.produk.index');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/produksi/pdf', [LaporanController::class, 'exportPdf'])
            ->name('laporan.produksi.pdf');

        Route::get('/laporan/produksi/excel', [LaporanController::class, 'exportExcel'])
            ->name('laporan.produksi.excel');

        // Riwayat Aktivitas
        Route::get('/riwayat', [RiwayatAktivitasController::class, 'index'])
            ->name('riwayat.index');
    });

});
