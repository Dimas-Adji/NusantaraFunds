<?php

use App\Http\Controllers\Admin\UserVerificationController;
use App\Http\Controllers\Manajer\Absensi\AbsensiByTanggalController;
use App\Http\Controllers\Manajer\Absensi\AbsensiCreateController;
use App\Http\Controllers\Manajer\Absensi\AbsensiDestroyController;
use App\Http\Controllers\Manajer\Absensi\AbsensiDetailController;
use App\Http\Controllers\Manajer\Absensi\AbsensiEditController;
use App\Http\Controllers\Manajer\Absensi\AbsensiIndexController;
use App\Http\Controllers\Manajer\Absensi\AbsensiKaryawanAktifController;
use App\Http\Controllers\Manajer\Absensi\AbsensiShowController;
use App\Http\Controllers\Manajer\Absensi\AbsensiStoreController;
use App\Http\Controllers\Manajer\Absensi\AbsensiUpdateController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanCreateController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanDestroyController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanEditController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanEditShiftsController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanIndexController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanShowController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanStoreController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanUpdateController;
use App\Http\Controllers\Manajer\Karyawan\KaryawanUpdateShiftsController;
use App\Http\Controllers\Manajer\Pendapatan\KategoriPendapatanDestroyController;
use App\Http\Controllers\Manajer\Pendapatan\KategoriPendapatanIndexController;
use App\Http\Controllers\Manajer\Pendapatan\KategoriPendapatanStoreController;
use App\Http\Controllers\Manajer\Pendapatan\KategoriPendapatanUpdateController;
use App\Http\Controllers\Manajer\Pendapatan\PendapatanCreateController;
use App\Http\Controllers\Manajer\Pendapatan\PendapatanDestroyController;
use App\Http\Controllers\Manajer\Pendapatan\PendapatanEditController;
use App\Http\Controllers\Manajer\Pendapatan\PendapatanIndexController;
use App\Http\Controllers\Manajer\Pendapatan\PendapatanShowController;
use App\Http\Controllers\Manajer\Pendapatan\PendapatanStatsController;
use App\Http\Controllers\Manajer\Pendapatan\PendapatanStoreController;
use App\Http\Controllers\Manajer\Pendapatan\PendapatanUpdateController;
use App\Http\Controllers\Manajer\Pengeluaran\KategoriPengeluaranDestroyController;
use App\Http\Controllers\Manajer\Pengeluaran\KategoriPengeluaranIndexController;
use App\Http\Controllers\Manajer\Pengeluaran\KategoriPengeluaranStoreController;
use App\Http\Controllers\Manajer\Pengeluaran\KategoriPengeluaranUpdateController;
use App\Http\Controllers\Manajer\Pengeluaran\PengeluaranCreateController;
use App\Http\Controllers\Manajer\Pengeluaran\PengeluaranDestroyController;
use App\Http\Controllers\Manajer\Pengeluaran\PengeluaranEditController;
use App\Http\Controllers\Manajer\Pengeluaran\PengeluaranIndexController;
use App\Http\Controllers\Manajer\Pengeluaran\PengeluaranShowController;
use App\Http\Controllers\Manajer\Pengeluaran\PengeluaranStatsController;
use App\Http\Controllers\Manajer\Pengeluaran\PengeluaranStoreController;
use App\Http\Controllers\Manajer\Pengeluaran\PengeluaranUpdateController;
use App\Http\Controllers\Manajer\Menu\KategoriMenuDestroyController;
use App\Http\Controllers\Manajer\Menu\KategoriMenuIndexController;
use App\Http\Controllers\Manajer\Menu\KategoriMenuStoreController;
use App\Http\Controllers\Manajer\Menu\KategoriMenuUpdateController;
use App\Http\Controllers\Manajer\Menu\MenuCreateController;
use App\Http\Controllers\Manajer\Menu\MenuDestroyController;
use App\Http\Controllers\Manajer\Menu\MenuEditController;
use App\Http\Controllers\Manajer\Menu\MenuIndexController;
use App\Http\Controllers\Manajer\Menu\MenuShowController;
use App\Http\Controllers\Manajer\Menu\MenuStoreController;
use App\Http\Controllers\Manajer\Menu\MenuUpdateController;
use App\Http\Controllers\Manajer\Menu\MenuTerlarisIndexController;
use App\Http\Controllers\Manajer\BahanBaku\BahanBakuCreateController;
use App\Http\Controllers\Manajer\BahanBaku\BahanBakuDestroyController;
use App\Http\Controllers\Manajer\BahanBaku\BahanBakuEditController;
use App\Http\Controllers\Manajer\BahanBaku\BahanBakuIndexController;
use App\Http\Controllers\Manajer\BahanBaku\BahanBakuShowController;
use App\Http\Controllers\Manajer\BahanBaku\BahanBakuStoreController;
use App\Http\Controllers\Manajer\BahanBaku\BahanBakuUpdateController;
use App\Http\Controllers\Manajer\BahanBaku\StokHarianIndexController;
use App\Http\Controllers\Manajer\BahanBaku\StokHarianStoreController;
use App\Http\Controllers\Manajer\PemakaianBahan\PemakaianBahanCreateController;
use App\Http\Controllers\Manajer\PemakaianBahan\PemakaianBahanIndexController;
use App\Http\Controllers\Manajer\PemakaianBahan\PemakaianBahanStoreController;
use App\Http\Controllers\Manajer\PemakaianBahan\PemakaianBahanShowController;
use App\Http\Controllers\Manajer\PemakaianBahan\PemakaianBahanDestroyController;
use App\Http\Controllers\Manajer\PembelianBahan\PembelianBahanCreateController;
use App\Http\Controllers\Manajer\PembelianBahan\PembelianBahanDestroyController;
use App\Http\Controllers\Manajer\PembelianBahan\PembelianBahanEditController;
use App\Http\Controllers\Manajer\PembelianBahan\PembelianBahanIndexController;
use App\Http\Controllers\Manajer\PembelianBahan\PembelianBahanShowController;
use App\Http\Controllers\Manajer\PembelianBahan\PembelianBahanStoreController;
use App\Http\Controllers\Manajer\PembelianBahan\PembelianBahanUpdateController;
use App\Http\Controllers\Manajer\Jabatan\JabatanDestroyController;
use App\Http\Controllers\Manajer\Jabatan\JabatanIndexController;
use App\Http\Controllers\Manajer\Jabatan\JabatanStoreController;
use App\Http\Controllers\Manajer\Jabatan\JabatanUpdateController;
use App\Http\Controllers\Manajer\Keuangan\LaporanKeuanganIndexController;
use App\Http\Controllers\Manajer\Keuangan\ModalCreateController;
use App\Http\Controllers\Manajer\Keuangan\ModalIndexController;
use App\Http\Controllers\Manajer\Keuangan\ModalStoreController;
use App\Http\Controllers\Manajer\Keuangan\RekapLabaRugiIndexController;
use App\Http\Controllers\Manajer\Keuangan\RekapLabaRugiManualController;
use App\Http\Controllers\Manajer\Keuangan\RekapLabaRugiStoreController;
use App\Http\Controllers\Manajer\Keuangan\UserProfitShareIndexController;
use App\Http\Controllers\Manajer\Supplier\SupplierIndexController;
use App\Http\Controllers\Manajer\ShiftKaryawan\ShiftKaryawanCreateController;
use App\Http\Controllers\Manajer\ShiftKaryawan\ShiftKaryawanDestroyController;
use App\Http\Controllers\Manajer\ShiftKaryawan\ShiftKaryawanEditController;
use App\Http\Controllers\Manajer\ShiftKaryawan\ShiftKaryawanEditMembersController;
use App\Http\Controllers\Manajer\ShiftKaryawan\ShiftKaryawanIndexController;
use App\Http\Controllers\Manajer\ShiftKaryawan\ShiftKaryawanStoreController;
use App\Http\Controllers\Manajer\ShiftKaryawan\ShiftKaryawanUpdateController;
use App\Http\Controllers\Manajer\ShiftKaryawan\ShiftKaryawanUpdateMembersController;
use App\Http\Controllers\Manajer\GajiKaryawan\GajiKaryawanIndexController;
use App\Http\Controllers\Manajer\GajiKaryawan\GajiKaryawanProsesController;
use App\Http\Controllers\Kasir\TransaksiCreateController;
use App\Http\Controllers\Kasir\TransaksiIndexController;
use App\Http\Controllers\Kasir\TransaksiOpenKasirController;
use App\Http\Controllers\Kasir\TransaksiShowController;
use App\Http\Controllers\Kasir\TransaksiStoreController;
use App\Http\Controllers\Kasir\TransaksiStrukController;
use App\Http\Controllers\Kasir\TransaksiTutupKasirController;
use App\Http\Controllers\Kasir\TransaksiTutupKasirShowController;
use App\Http\Controllers\Kasir\PelangganCreateController;
use App\Http\Controllers\Kasir\PelangganDestroyController;
use App\Http\Controllers\Kasir\PelangganEditController;
use App\Http\Controllers\Kasir\PelangganIndexController;
use App\Http\Controllers\Kasir\PelangganStoreController;
use App\Http\Controllers\Kasir\PelangganUpdateController;
use App\Http\Controllers\RoleDashboardController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [RoleDashboardController::class, 'admin'])->name('dashboard');

        Route::get('/user-verification', [UserVerificationController::class, 'index'])
            ->name('user-verification.index');
        Route::get('/user-verification/{user}', [UserVerificationController::class, 'show'])
            ->name('user-verification.show');
        Route::patch('/user-verification/{user}', [UserVerificationController::class, 'updateStatus'])
            ->name('user-verification.update-status');
        Route::delete('/user-verification/{user}', [UserVerificationController::class, 'destroy'])
            ->name('user-verification.destroy');
    });

    Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [RoleDashboardController::class, 'owner'])->name('dashboard');

        // Akses laporan keuangan & rekap laba rugi (read-only)
        Route::get('/laporan-keuangan', LaporanKeuanganIndexController::class)->name('laporan-keuangan');
        Route::get('/rekap-laba-rugi', RekapLabaRugiIndexController::class)->name('rekap-laba-rugi');
        Route::get('/rekap-laba-rugi/manual', RekapLabaRugiManualController::class)->name('rekap-laba-rugi.manual');

        // Akses data pendapatan & pengeluaran (index)
        Route::get('/pendapatan', PendapatanIndexController::class)->name('pendapatan');
        Route::get('/pendapatan/{pendapatan}', PendapatanShowController::class)->name('pendapatan.show');
        Route::get('/pengeluaran', PengeluaranIndexController::class)->name('pengeluaran');
        Route::get('/pengeluaran/{pengeluaran}', PengeluaranShowController::class)->name('pengeluaran.show');

        // Akses modal usaha & user profit share
        Route::get('/modal', ModalIndexController::class)->name('modal');
        Route::get('/user-profit-share', UserProfitShareIndexController::class)->name('user-profit-share');

        // Akses data operasional (read-only)
        Route::get('/bahan-baku', BahanBakuIndexController::class)->name('bahan-baku');
        Route::get('/bahan-baku/{bahan}', BahanBakuShowController::class)->name('bahan-baku.show');
        Route::get('/pembelian-bahan', PembelianBahanIndexController::class)->name('pembelian-bahan');
        Route::get('/pembelian-bahan/{pembelian}', PembelianBahanShowController::class)->name('pembelian-bahan.show');
        Route::get('/menu', MenuIndexController::class)->name('menu');
        Route::get('/menu/{menu}', MenuShowController::class)->name('menu.show');
        Route::get('/pemakaian-bahan', PemakaianBahanIndexController::class)->name('pemakaian-bahan');
        Route::get('/pemakaian-bahan/{pemakaian}', PemakaianBahanShowController::class)->name('pemakaian-bahan.show');

        // Akses data SDM (read-only)
        Route::get('/karyawan', KaryawanIndexController::class)->name('karyawan');
        Route::get('/karyawan/{karyawan}', KaryawanShowController::class)->name('karyawan.show');
        Route::get('/shift-karyawan', ShiftKaryawanIndexController::class)->name('shift-karyawan');
        Route::get('/shift-karyawan/{shift}/karyawan', ShiftKaryawanEditMembersController::class)->name('shift-karyawan.karyawan');
    });

    Route::middleware('role:manajer')->prefix('manajer')->name('manajer.')->group(function () {
        Route::get('/dashboard', [RoleDashboardController::class, 'manajer'])->name('dashboard');

        Route::get('/pendapatan', PendapatanIndexController::class)->name('pendapatan');
        Route::get('/pendapatan/stats', PendapatanStatsController::class)->name('pendapatan.stats');
        Route::get('/pendapatan/create', PendapatanCreateController::class)->name('pendapatan.create');
        Route::get('/pendapatan/{pendapatan}', PendapatanShowController::class)->name('pendapatan.show');
        Route::get('/pendapatan/{pendapatan}/edit', PendapatanEditController::class)->name('pendapatan.edit');
        Route::post('/pendapatan', PendapatanStoreController::class)->name('pendapatan.store');
        Route::put('/pendapatan/{pendapatan}', PendapatanUpdateController::class)->name('pendapatan.update');
        Route::delete('/pendapatan/{pendapatan}', PendapatanDestroyController::class)->name('pendapatan.destroy');
        Route::get('/kategori-pendapatan', KategoriPendapatanIndexController::class)->name('pendapatan.kategori');
        Route::post('/kategori-pendapatan', KategoriPendapatanStoreController::class)->name('pendapatan.kategori.store');
        Route::put('/kategori-pendapatan/{kategori}', KategoriPendapatanUpdateController::class)->name('pendapatan.kategori.update');
        Route::delete('/kategori-pendapatan/{kategori}', KategoriPendapatanDestroyController::class)->name('pendapatan.kategori.destroy');
        Route::get('/pengeluaran', PengeluaranIndexController::class)->name('pengeluaran');
        Route::get('/kategori-pengeluaran', KategoriPengeluaranIndexController::class)->name('pengeluaran.kategori');
        Route::get('/pengeluaran/create', PengeluaranCreateController::class)->name('pengeluaran.create');
        Route::get('/pengeluaran/{pengeluaran}', PengeluaranShowController::class)->name('pengeluaran.show');
        Route::get('/pengeluaran/{pengeluaran}/edit', PengeluaranEditController::class)->name('pengeluaran.edit');
        Route::get('/pengeluaran/stats', PengeluaranStatsController::class)->name('pengeluaran.stats');
        Route::post('/pengeluaran', PengeluaranStoreController::class)->name('pengeluaran.store');
        Route::put('/pengeluaran/{pengeluaran}', PengeluaranUpdateController::class)->name('pengeluaran.update');
        Route::delete('/pengeluaran/{pengeluaran}', PengeluaranDestroyController::class)->name('pengeluaran.destroy');

        Route::post('/kategori-pengeluaran', KategoriPengeluaranStoreController::class)->name('pengeluaran.kategori.store');
        Route::put('/kategori-pengeluaran/{kategori}', KategoriPengeluaranUpdateController::class)->name('pengeluaran.kategori.update');
        Route::delete('/kategori-pengeluaran/{kategori}', KategoriPengeluaranDestroyController::class)->name('pengeluaran.kategori.destroy');
        Route::get('/laporan-keuangan', LaporanKeuanganIndexController::class)->name('laporan-keuangan');
        Route::get('/modal', ModalIndexController::class)->name('modal');
        Route::get('/modal/create', ModalCreateController::class)->name('modal.create');
        Route::post('/modal', ModalStoreController::class)->name('modal.store');
        Route::get('/rekap-laba-rugi', RekapLabaRugiIndexController::class)->name('rekap-laba-rugi');
        Route::get('/rekap-laba-rugi/manual', RekapLabaRugiManualController::class)->name('rekap-laba-rugi.manual');
        Route::post('/rekap-laba-rugi', RekapLabaRugiStoreController::class)->name('rekap-laba-rugi.store');
        Route::get('/user-profit-share', UserProfitShareIndexController::class)->name('user-profit-share');

        Route::get('/supplier', SupplierIndexController::class)->name('supplier');

        Route::get('/karyawan', KaryawanIndexController::class)->name('karyawan');
        Route::get('/karyawan/create', KaryawanCreateController::class)->name('karyawan.create');
        Route::post('/karyawan', KaryawanStoreController::class)->name('karyawan.store');
        Route::get('/karyawan/{karyawan}', KaryawanShowController::class)->name('karyawan.show');
        Route::get('/karyawan/{karyawan}/shifts', KaryawanEditShiftsController::class)->name('karyawan.shifts');
        Route::post('/karyawan/{karyawan}/shifts', KaryawanUpdateShiftsController::class)->name('karyawan.shifts.update');
        Route::get('/karyawan/{karyawan}/edit', KaryawanEditController::class)->name('karyawan.edit');
        Route::put('/karyawan/{karyawan}', KaryawanUpdateController::class)->name('karyawan.update');
        Route::delete('/karyawan/{karyawan}', KaryawanDestroyController::class)->name('karyawan.destroy');

        Route::get('/jabatan-karyawan', JabatanIndexController::class)->name('karyawan.jabatan');
        Route::post('/jabatan-karyawan', JabatanStoreController::class)->name('karyawan.jabatan.store');
        Route::put('/jabatan-karyawan/{jabatan}', JabatanUpdateController::class)->name('karyawan.jabatan.update');
        Route::delete('/jabatan-karyawan/{jabatan}', JabatanDestroyController::class)->name('karyawan.jabatan.destroy');

        Route::get('/shift-karyawan', ShiftKaryawanIndexController::class)->name('shift-karyawan');
        Route::get('/shift-karyawan/create', ShiftKaryawanCreateController::class)->name('shift-karyawan.create');
        Route::post('/shift-karyawan', ShiftKaryawanStoreController::class)->name('shift-karyawan.store');
        Route::get('/shift-karyawan/{shift}/edit', ShiftKaryawanEditController::class)->name('shift-karyawan.edit');
        Route::get('/shift-karyawan/{shift}/karyawan', ShiftKaryawanEditMembersController::class)->name('shift-karyawan.karyawan');
        Route::post('/shift-karyawan/{shift}/karyawan', ShiftKaryawanUpdateMembersController::class)->name('shift-karyawan.karyawan.update');
        Route::put('/shift-karyawan/{shift}', ShiftKaryawanUpdateController::class)->name('shift-karyawan.update');
        Route::delete('/shift-karyawan/{shift}', ShiftKaryawanDestroyController::class)->name('shift-karyawan.destroy');

        Route::get('/absensi', AbsensiIndexController::class)->name('absensi');
        Route::get('/absensi/create', AbsensiCreateController::class)->name('absensi.create');
        Route::get('/absensi/{tanggal}', AbsensiShowController::class)->name('absensi.show');
        Route::get('/absensi/{tanggal}/edit', AbsensiEditController::class)->name('absensi.edit');
        Route::post('/absensi', AbsensiStoreController::class)->name('absensi.store');
        Route::post('/absensi/update', AbsensiUpdateController::class)->name('absensi.update');
        Route::delete('/absensi/{tanggal}', AbsensiDestroyController::class)->name('absensi.destroy');
        Route::get('/detail-absensi', AbsensiDetailController::class)->name('detail-absensi');
        Route::get('/absensi/karyawan-aktif', AbsensiKaryawanAktifController::class)->name('absensi.karyawan-aktif');
        Route::get('/absensi/by-tanggal', AbsensiByTanggalController::class)->name('absensi.by-tanggal');

        Route::get('/gaji-karyawan', GajiKaryawanIndexController::class)->name('gaji-karyawan');
        

        Route::get('/bahan-baku', BahanBakuIndexController::class)->name('bahan-baku');
        Route::get('/bahan-baku/create', BahanBakuCreateController::class)->name('bahan-baku.create');
        Route::post('/bahan-baku', BahanBakuStoreController::class)->name('bahan-baku.store');
        Route::get('/bahan-baku/{bahan}', BahanBakuShowController::class)->name('bahan-baku.show');
        Route::get('/bahan-baku/{bahan}/edit', BahanBakuEditController::class)->name('bahan-baku.edit');
        Route::put('/bahan-baku/{bahan}', BahanBakuUpdateController::class)->name('bahan-baku.update');
        Route::delete('/bahan-baku/{bahan}', BahanBakuDestroyController::class)->name('bahan-baku.destroy');

        Route::get('/pembelian-bahan', PembelianBahanIndexController::class)->name('pembelian-bahan');
        Route::get('/pembelian-bahan/create', PembelianBahanCreateController::class)->name('pembelian-bahan.create');
        Route::post('/pembelian-bahan', PembelianBahanStoreController::class)->name('pembelian-bahan.store');
        Route::get('/pembelian-bahan/{pembelian}', PembelianBahanShowController::class)->name('pembelian-bahan.show');
        Route::get('/pembelian-bahan/{pembelian}/edit', PembelianBahanEditController::class)->name('pembelian-bahan.edit');
        Route::put('/pembelian-bahan/{pembelian}', PembelianBahanUpdateController::class)->name('pembelian-bahan.update');
        Route::delete('/pembelian-bahan/{pembelian}', PembelianBahanDestroyController::class)->name('pembelian-bahan.destroy');

        Route::get('/pemakaian-bahan', PemakaianBahanIndexController::class)->name('pemakaian-bahan');
        Route::get('/pemakaian-bahan/create', PemakaianBahanCreateController::class)->name('pemakaian-bahan.create');
        Route::get('/pemakaian-bahan/{pemakaian}', PemakaianBahanShowController::class)->name('pemakaian-bahan.show');
        Route::delete('/pemakaian-bahan/{pemakaian}', PemakaianBahanDestroyController::class)->name('pemakaian-bahan.destroy');
        Route::post('/pemakaian-bahan', PemakaianBahanStoreController::class)->name('pemakaian-bahan.store');

        Route::get('/stok-harian', StokHarianIndexController::class)->name('stok-harian');
        Route::post('/stok-harian', StokHarianStoreController::class)->name('stok-harian.store');

        Route::get('/menu', MenuIndexController::class)->name('menu');
        Route::get('/menu/terlaris', MenuTerlarisIndexController::class)->name('menu.terlaris');
        Route::get('/menu/create', MenuCreateController::class)->name('menu.create');
        Route::post('/menu', MenuStoreController::class)->name('menu.store');
        Route::get('/menu/{menu}', MenuShowController::class)->name('menu.show');
        Route::get('/menu/{menu}/edit', MenuEditController::class)->name('menu.edit');
        Route::put('/menu/{menu}', MenuUpdateController::class)->name('menu.update');
        Route::delete('/menu/{menu}', MenuDestroyController::class)->name('menu.destroy');
        Route::get('/kategori-menu', KategoriMenuIndexController::class)->name('menu.kategori');
        Route::post('/kategori-menu', KategoriMenuStoreController::class)->name('menu.kategori.store');
        Route::put('/kategori-menu/{kategori}', KategoriMenuUpdateController::class)->name('menu.kategori.update');
        Route::delete('/kategori-menu/{kategori}', KategoriMenuDestroyController::class)->name('menu.kategori.destroy');
    });

    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [RoleDashboardController::class, 'kasir'])->name('dashboard');

        Route::get('/transaksi', TransaksiCreateController::class)->name('transaksi.create');
        Route::post('/transaksi', TransaksiStoreController::class)->name('transaksi.store');
        Route::get('/transaksi/riwayat', TransaksiIndexController::class)->name('transaksi.index');
        Route::get('/transaksi/tutup-kasir', TransaksiTutupKasirShowController::class)->name('transaksi.tutup-kasir.show');
        Route::post('/transaksi/buka-kasir', TransaksiOpenKasirController::class)->name('transaksi.buka-kasir');
        Route::post('/transaksi/tutup-kasir', TransaksiTutupKasirController::class)->name('transaksi.tutup-kasir');
        Route::get('/transaksi/{transaksi}', TransaksiShowController::class)->name('transaksi.show');
        Route::get('/transaksi/{transaksi}/struk', TransaksiStrukController::class)->name('transaksi.struk');

        Route::get('/pelanggan', PelangganIndexController::class)->name('pelanggan.index');
        Route::get('/pelanggan/create', PelangganCreateController::class)->name('pelanggan.create');
        Route::get('/pelanggan/{pelanggan}/edit', PelangganEditController::class)->name('pelanggan.edit');
        Route::post('/pelanggan', PelangganStoreController::class)->name('pelanggan.store');
        Route::put('/pelanggan/{pelanggan}', PelangganUpdateController::class)->name('pelanggan.update');
        Route::delete('/pelanggan/{pelanggan}', PelangganDestroyController::class)->name('pelanggan.destroy');
    });

    // Settings accessible by all roles
    Route::middleware('role:admin,owner,manajer,kasir')->group(function () {
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.update-profile');
        Route::post('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');
    });
});

require __DIR__.'/auth.php';
