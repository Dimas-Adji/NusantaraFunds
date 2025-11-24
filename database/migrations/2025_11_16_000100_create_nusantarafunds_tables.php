<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->uuid('id_user')->primary();
            $table->string('nama_depan', 50);
            $table->string('nama_belakang', 50);
            $table->string('no_hp', 15);
            $table->string('email', 100)->unique();
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'owner', 'manajer', 'kasir']);
            $table->enum('status_verifikasi', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('alasan_penolakan')->nullable();
            $table->dateTime('tanggal_verifikasi')->nullable();
            $table->uuid('id_admin_verifikasi')->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->dateTime('tanggal_daftar')->useCurrent();
            $table->string('remember_token', 64)->nullable();
            $table->dateTime('token_expiry')->nullable();
            $table->boolean('is_deleted')->default(false);

            $table->foreign('id_admin_verifikasi')->references('id_user')->on('user');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('user_id', 36)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();

            $table->foreign('user_id')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('jabatan', function (Blueprint $table) {
            $table->string('id_jabatan', 36)->primary();
            $table->string('nama_jabatan', 50)->unique();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('kategori_menu', function (Blueprint $table) {
            $table->string('id_kategori', 36)->primary();
            $table->string('nama_kategori', 50)->unique();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('kategori_pengeluaran', function (Blueprint $table) {
            $table->string('id_kategori', 36)->primary();
            $table->string('nama_kategori', 50)->unique();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->string('id_pelanggan', 36)->primary();
            $table->string('nama_pelanggan', 100);
            $table->string('no_hp', 15);
        });

        Schema::create('shift_karyawan', function (Blueprint $table) {
            $table->string('id_shift', 36)->primary();
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']);
            $table->time('jam_masuk');
            $table->time('jam_keluar');
            $table->text('keterangan_shift')->nullable();
            $table->dateTime('tanggal_terjadi')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('karyawan', function (Blueprint $table) {
            $table->string('id_karyawan', 36)->primary();
            $table->string('nama', 100);
            $table->string('poto_profile', 255)->nullable();
            $table->decimal('gaji_pokok', 10, 2);
            $table->decimal('tunjangan', 10, 2)->default(0);
            $table->boolean('status_aktif')->default(true);
            $table->string('id_jabatan', 36)->nullable();
            $table->uuid('id_user')->nullable();
            $table->dateTime('tanggal_bergabung')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('update_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_jabatan')->references('id_jabatan')->on('jabatan');
            $table->foreign('id_user')->references('id_user')->on('user');
        });

        Schema::create('karyawan_shift', function (Blueprint $table) {
            $table->string('id_karyawan', 36);
            $table->string('id_shift', 36);

            $table->primary(['id_karyawan', 'id_shift']);
            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->cascadeOnDelete();
            $table->foreign('id_shift')->references('id_shift')->on('shift_karyawan')->cascadeOnDelete();
        });

        Schema::create('absensi', function (Blueprint $table) {
            $table->string('id_absensi', 36)->primary();
            $table->string('id_karyawan', 36);
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->enum('status_hadir', ['hadir', 'tidak hadir']);
            $table->text('keterangan_absen')->nullable();
            $table->integer('terlambat_menit')->default(0);
            $table->decimal('potongan_terlambat', 10, 2)->default(0);
            $table->decimal('potongan_absen', 10, 2)->default(0);
            $table->enum('jenis_absen', ['alpha', 'sakit', 'izin', 'cuti'])->default('alpha');
            $table->string('bukti_sakit', 255)->nullable();

            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->cascadeOnDelete();
        });

        Schema::create('potongan_perhari', function (Blueprint $table) {
            $table->string('id_perhari', 36)->primary();
            $table->string('id_karyawan', 36);
            $table->decimal('jumlah_perhari', 10, 2);
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->cascadeOnDelete();
        });

        Schema::create('potongan_permenit', function (Blueprint $table) {
            $table->string('id_permenit', 36)->primary();
            $table->string('id_karyawan', 36);
            $table->decimal('nominal_permenit', 10, 2);
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->cascadeOnDelete();
        });

        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->string('id_bahan', 36)->primary();
            $table->string('nama_bahan', 100);
            $table->string('satuan', 20);
            $table->decimal('stok', 10, 2)->default(0);
            $table->decimal('stok_sisa_kemarin', 10, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('menu', function (Blueprint $table) {
            $table->string('id_menu', 36)->primary();
            $table->string('nama_menu', 100);
            $table->string('id_kategori', 36);
            $table->decimal('harga', 10, 2);
            $table->integer('stok')->default(0);
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->boolean('is_deleted')->default(false);
            $table->string('foto_menu', 255)->nullable();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori_menu')->cascadeOnDelete();
            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('diskon_total', function (Blueprint $table) {
            $table->string('id_diskon', 36)->primary();
            $table->decimal('min_total', 10, 2);
            $table->decimal('max_total', 10, 2)->nullable();
            $table->decimal('persen_diskon', 5, 2);
        });

        Schema::create('diskon_menu', function (Blueprint $table) {
            $table->string('id_diskon', 36)->primary();
            $table->string('id_menu', 36);
            $table->integer('min_jumlah');
            $table->decimal('persen_diskon', 5, 2);

            $table->foreign('id_menu')->references('id_menu')->on('menu')->cascadeOnDelete();
        });

        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('id_transaksi', 36)->primary();
            $table->dateTime('tanggal')->useCurrent();
            $table->uuid('id_kasir');
            $table->decimal('total_sebelum_diskon', 10, 2);
            $table->decimal('diskon_total', 10, 2)->default(0);
            $table->decimal('total_bayar', 10, 2);
            $table->enum('metode_pembayaran', ['cash', 'dana', 'qris']);
            $table->enum('status_pembayaran', ['lunas', 'pending'])->default('lunas');
            $table->string('id_pelanggan', 36)->nullable();
            $table->boolean('is_deleted')->default(false);

            $table->foreign('id_kasir')->references('id_user')->on('user');
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->nullOnDelete();
        });

        Schema::create('transaksi_detail', function (Blueprint $table) {
            $table->string('id_detail', 36)->primary();
            $table->string('id_transaksi', 36);
            $table->string('id_menu', 36);
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('diskon_menu', 10, 2)->default(0);

            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->cascadeOnDelete();
            $table->foreign('id_menu')->references('id_menu')->on('menu');
        });

        Schema::create('pendapatan', function (Blueprint $table) {
            $table->string('id_pendapatan', 36)->primary();
            $table->string('id_transaksi_detail', 36)->nullable();
            $table->string('sumber_pendapatan', 100);
            $table->decimal('jumlah_pendapatan', 10, 2);
            $table->text('keterangan')->nullable();
            $table->string('foto_bukti', 255)->nullable();
            $table->dateTime('tanggal_pendapatan')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_transaksi_detail')->references('id_detail')->on('transaksi_detail')->nullOnDelete();
            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->string('id_pengeluaran', 36)->primary();
            $table->dateTime('tanggal')->useCurrent();
            $table->string('id_kategori', 36);
            $table->text('keterangan')->nullable();
            $table->decimal('jumlah', 10, 2);
            $table->string('foto_bukti', 255)->nullable();
            $table->dateTime('tanggal_terjadi')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori_pengeluaran')->cascadeOnDelete();
            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('hutang_pelanggan', function (Blueprint $table) {
            $table->string('id_hutang', 36)->primary();
            $table->string('id_transaksi', 36)->unique();
            $table->date('tanggal_hutang');
            $table->decimal('jumlah_terhutang', 10, 2);
            $table->decimal('jumlah_terbayar', 10, 2)->default(0);
            $table->date('tanggal_pelunasan')->nullable();
            $table->text('keterangan_hutang')->nullable();

            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->cascadeOnDelete();
        });

        Schema::create('gaji_bulanan', function (Blueprint $table) {
            $table->string('id_gaji', 36)->primary();
            $table->string('id_karyawan', 36);
            $table->date('bulan');
            $table->decimal('gaji_pokok', 10, 2);
            $table->decimal('tunjangan', 10, 2)->default(0);
            $table->decimal('total_bonus', 10, 2)->default(0);
            $table->decimal('total_potongan', 10, 2)->default(0);
            $table->decimal('gaji_bersih', 10, 2);

            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->cascadeOnDelete();
        });

        Schema::create('bonus_karyawan', function (Blueprint $table) {
            $table->string('id_bonus', 36)->primary();
            $table->string('id_karyawan', 36);
            $table->decimal('jumlah_bonus', 10, 2);
            $table->date('bulan');
            $table->enum('tipe_bonus', ['regular', 'reward tepat waktu', 'bonus manual']);
            $table->text('keterangan_bonus')->nullable();
            $table->dateTime('tanggal_terjadi')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->cascadeOnDelete();
        });

        Schema::create('pembelian_bahan', function (Blueprint $table) {
            $table->string('id_pembelian', 36)->primary();
            $table->string('id_bahan', 36);
            $table->dateTime('tanggal_pembelian')->nullable();
            $table->decimal('jumlah', 10, 2);
            $table->decimal('harga_satuan', 10, 2);
            $table->decimal('total_harga', 10, 2);
            $table->text('keterangan')->nullable();
            $table->string('foto_bahan', 255)->nullable();
            $table->string('foto_bukti', 255)->nullable();
            $table->dateTime('tanggal_terjadi')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku')->cascadeOnDelete();
        });

        Schema::create('penggunaan_bahan', function (Blueprint $table) {
            $table->string('id_penggunaan', 36)->primary();
            $table->string('id_bahan', 36);
            $table->dateTime('tanggal')->useCurrent();
            $table->decimal('jumlah_digunakan', 10, 2);
            $table->text('keterangan')->nullable();
            $table->dateTime('tanggal_terjadi')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku')->cascadeOnDelete();
        });

        Schema::create('rekap_laba_rugi', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->integer('bulan');
            $table->integer('tahun');
            $table->decimal('total_pendapatan', 12, 2);
            $table->decimal('total_pengeluaran', 12, 2);
            $table->decimal('laba_rugi', 12, 2);
            $table->dateTime('tanggal_rekap')->nullable()->useCurrent();
            $table->date('tanggal_awal')->nullable();
            $table->date('tanggal_akhir')->nullable();
            $table->boolean('is_rekap_ulang')->default(false);
            $table->string('id_rekap_sebelumnya', 36)->nullable();
            $table->dateTime('tanggal_terjadi')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['bulan', 'tahun']);
            $table->unique(['tanggal_awal', 'tanggal_akhir']);
            $table->foreign('id_rekap_sebelumnya')->references('id')->on('rekap_laba_rugi');
        });

        Schema::create('pembagian_laba', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('id_rekap_laba_rugi', 36);
            $table->decimal('untuk_owner', 12, 2);
            $table->decimal('untuk_manajer', 12, 2);
            $table->decimal('untuk_cadangan', 12, 2);
            $table->decimal('untuk_modal_bahan', 12, 2)->default(0);
            $table->enum('status_pembagian', ['draft', 'final'])->default('draft');
            $table->dateTime('tanggal_terjadi')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_rekap_laba_rugi')->references('id')->on('rekap_laba_rugi')->cascadeOnDelete();
        });

        Schema::create('pembagian_laba_detail', function (Blueprint $table) {
            $table->string('id_detail', 36)->primary();
            $table->string('id_pembagian_laba', 36);
            $table->uuid('id_user');
            $table->enum('role', ['owner', 'manajer']);
            $table->decimal('jumlah', 12, 2);

            $table->foreign('id_pembagian_laba')->references('id')->on('pembagian_laba');
            $table->foreign('id_user')->references('id_user')->on('user');
        });

        Schema::create('penggunaan_modal_bahan', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('id_pembagian_laba', 36);
            $table->dateTime('tanggal_penggunaan')->useCurrent();
            $table->decimal('jumlah_digunakan', 12, 2);
            $table->text('keterangan')->nullable();
            $table->string('id_pembelian_bahan', 36)->nullable();

            $table->foreign('id_pembagian_laba')->references('id')->on('pembagian_laba')->cascadeOnDelete();
            $table->foreign('id_pembelian_bahan')->references('id_pembelian')->on('pembelian_bahan')->nullOnDelete();
        });

        Schema::create('user_profit_share', function (Blueprint $table) {
            $table->string('id_share', 36)->primary();
            $table->uuid('id_user');
            $table->enum('role', ['owner', 'manajer']);
            $table->decimal('persen', 5, 2);
            $table->boolean('aktif')->default(true);
            $table->integer('periode_bulan')->nullable();
            $table->integer('periode_tahun')->nullable();

            $table->foreign('id_user')->references('id_user')->on('user');
        });

        Schema::create('log_admin_aktivitas', function (Blueprint $table) {
            $table->string('id_log', 36)->primary();
            $table->uuid('id_admin');
            $table->string('tipe_aktivitas', 50);
            $table->text('deskripsi');
            $table->string('id_referensi', 36)->nullable();
            $table->dateTime('tanggal_aktivitas')->useCurrent();

            $table->foreign('id_admin')->references('id_user')->on('user');
        });

        Schema::create('notifikasi_user', function (Blueprint $table) {
            $table->string('id_notifikasi', 36)->primary();
            $table->uuid('id_user');
            $table->string('judul', 100);
            $table->text('pesan');
            $table->enum('tipe', ['info', 'success', 'warning', 'error'])->default('info');
            $table->dateTime('tanggal_dibuat')->useCurrent();
            $table->boolean('status_dibaca')->default(false);
            $table->dateTime('tanggal_dibaca')->nullable();

            $table->foreign('id_user')->references('id_user')->on('user')->cascadeOnDelete();
        });

        Schema::create('resep_menu', function (Blueprint $table) {
            $table->string('id_resep', 36)->primary();
            $table->string('id_menu', 36);
            $table->string('id_bahan', 36);
            $table->decimal('jumlah_bahan', 10, 2);
            $table->string('satuan', 20);
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_menu')->references('id_menu')->on('menu')->cascadeOnDelete();
            $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku')->cascadeOnDelete();
        });

        DB::unprepared(<<<SQL
CREATE TRIGGER after_pembelian_bahan_insert AFTER INSERT ON pembelian_bahan FOR EACH ROW
BEGIN
    DECLARE kategori_pengeluaran_id VARCHAR(36);
    DECLARE deskripsi_pengeluaran TEXT;

    UPDATE bahan_baku
    SET stok = stok + NEW.jumlah
    WHERE id_bahan = NEW.id_bahan;

    SELECT id_kategori INTO kategori_pengeluaran_id
    FROM kategori_pengeluaran
    WHERE nama_kategori = 'Pembelian Bahan Baku'
    LIMIT 1;

    SET deskripsi_pengeluaran = CONCAT(
        'Pembelian ', NEW.jumlah, ' ',
        (SELECT satuan FROM bahan_baku WHERE id_bahan = NEW.id_bahan), ' ',
        (SELECT nama_bahan FROM bahan_baku WHERE id_bahan = NEW.id_bahan)
    );

    INSERT INTO pengeluaran (
        id_pengeluaran,
        tanggal,
        id_kategori,
        keterangan,
        jumlah,
        foto_bukti,
        tanggal_terjadi,
        id_manajer_input,
        id_manajer_update,
        created_at,
        updated_at
    ) VALUES (
        UUID(),
        NEW.tanggal_pembelian,
        kategori_pengeluaran_id,
        deskripsi_pengeluaran,
        NEW.total_harga,
        NEW.foto_bukti,
        NEW.tanggal_terjadi,
        NEW.id_manajer_input,
        NEW.id_manajer_update,
        NEW.created_at,
        NEW.updated_at
    );
END;
SQL);

        DB::unprepared(<<<SQL
CREATE TRIGGER after_penggunaan_bahan_insert AFTER INSERT ON penggunaan_bahan FOR EACH ROW
BEGIN
    UPDATE bahan_baku
    SET stok = stok - NEW.jumlah_digunakan
    WHERE id_bahan = NEW.id_bahan;
END;
SQL);

        DB::unprepared(<<<SQL
CREATE TRIGGER after_transaksi_pending_insert AFTER INSERT ON transaksi FOR EACH ROW
BEGIN
    IF NEW.metode_pembayaran = 'cash' AND NEW.status_pembayaran = 'pending' THEN
        INSERT INTO hutang_pelanggan (
            id_hutang,
            id_transaksi,
            tanggal_hutang,
            jumlah_terhutang,
            jumlah_terbayar,
            keterangan_hutang
        ) VALUES (
            UUID(),
            NEW.id_transaksi,
            CURDATE(),
            NEW.total_bayar,
            0,
            'Hutang dari transaksi cash'
        );
    END IF;
END;
SQL);

        DB::unprepared(<<<SQL
CREATE TRIGGER after_transaksi_detail_insert AFTER INSERT ON transaksi_detail FOR EACH ROW
BEGIN
    UPDATE menu
    SET stok = stok - NEW.jumlah
    WHERE id_menu = NEW.id_menu;

    INSERT INTO pendapatan (
        id_pendapatan,
        id_transaksi_detail,
        sumber_pendapatan,
        jumlah_pendapatan,
        keterangan,
        tanggal_pendapatan,
        created_at,
        updated_at
    ) VALUES (
        UUID(),
        NEW.id_detail,
        'Penjualan Menu',
        NEW.subtotal - NEW.diskon_menu,
        'Pendapatan dari penjualan menu',
        NOW(),
        NOW(),
        NOW()
    );
END;
SQL);

        DB::unprepared(file_get_contents(database_path('sql/views_and_procedures.sql')));
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_transaksi_detail_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_transaksi_pending_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_penggunaan_bahan_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_pembelian_bahan_insert');

        $tables = [
            'resep_menu',
            'notifikasi_user',
            'log_admin_aktivitas',
            'user_profit_share',
            'penggunaan_modal_bahan',
            'pembagian_laba_detail',
            'pembagian_laba',
            'rekap_laba_rugi',
            'penggunaan_bahan',
            'pembelian_bahan',
            'bonus_karyawan',
            'gaji_bulanan',
            'hutang_pelanggan',
            'pengeluaran',
            'pendapatan',
            'transaksi_detail',
            'transaksi',
            'diskon_menu',
            'diskon_total',
            'menu',
            'bahan_baku',
            'potongan_permenit',
            'potongan_perhari',
            'absensi',
            'karyawan_shift',
            'karyawan',
            'shift_karyawan',
            'pelanggan',
            'kategori_pengeluaran',
            'kategori_menu',
            'jabatan',
            'sessions',
            'password_reset_tokens',
            'user',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
