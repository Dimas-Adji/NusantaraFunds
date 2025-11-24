<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_pembelian_bahan_insert');

        DB::unprepared(<<<SQL
CREATE TRIGGER after_pembelian_bahan_insert AFTER INSERT ON pembelian_bahan FOR EACH ROW
BEGIN
    DECLARE kategori_pengeluaran_id VARCHAR(36);
    DECLARE existing_pengeluaran_id VARCHAR(36);
    DECLARE deskripsi_pengeluaran TEXT;

    -- Update stok bahan
    UPDATE bahan_baku
    SET stok = stok + NEW.jumlah
    WHERE BINARY id_bahan = BINARY NEW.id_bahan;

    -- Ambil kategori pengeluaran "Pembelian Bahan Baku" (pakai BINARY untuk hindari konflik collation)
    SELECT id_kategori INTO kategori_pengeluaran_id
    FROM kategori_pengeluaran
    WHERE BINARY nama_kategori = BINARY 'Pembelian Bahan Baku'
    LIMIT 1;

    SET existing_pengeluaran_id = NULL;

    -- Cari pengeluaran existing untuk transaksi pembelian yang sama (gunakan BINARY pada UUID)
    IF NEW.id_transaksi_pembelian IS NOT NULL THEN
        SELECT id_pengeluaran INTO existing_pengeluaran_id
        FROM pengeluaran
        WHERE BINARY id_transaksi_pembelian = BINARY NEW.id_transaksi_pembelian
        LIMIT 1;
    END IF;

    IF existing_pengeluaran_id IS NULL THEN
        SET deskripsi_pengeluaran = CONCAT(
            'Pembelian bahan baku (',
            DATE_FORMAT(NEW.tanggal_pembelian, '%d-%m-%Y'),
            ')'
        );

        INSERT INTO pengeluaran (
            id_pengeluaran,
            tanggal,
            id_kategori,
            id_transaksi_pembelian,
            nama_pengeluaran,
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
            NEW.id_transaksi_pembelian,
            'Pembelian Bahan Baku',
            deskripsi_pengeluaran,
            NEW.total_harga,
            NEW.foto_bukti,
            NEW.tanggal_terjadi,
            NEW.id_manajer_input,
            NEW.id_manajer_update,
            NEW.created_at,
            NEW.updated_at
        );
    ELSE
        UPDATE pengeluaran
        SET jumlah = jumlah + NEW.total_harga,
            updated_at = NOW()
        WHERE id_pengeluaran = existing_pengeluaran_id;
    END IF;
END;
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_pembelian_bahan_insert');

        // Kembalikan ke trigger sederhana per-baris (tanpa grouping). Jika perlu, bisa disesuaikan lagi.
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
    WHERE BINARY nama_kategori = BINARY 'Pembelian Bahan Baku'
    LIMIT 1;

    SET deskripsi_pengeluaran = CONCAT(
        'Pembelian ', NEW.jumlah, ' ',
        (SELECT satuan FROM bahan_baku WHERE BINARY id_bahan = BINARY NEW.id_bahan), ' ',
        (SELECT nama_bahan FROM bahan_baku WHERE BINARY id_bahan = BINARY NEW.id_bahan)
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
    }
};
