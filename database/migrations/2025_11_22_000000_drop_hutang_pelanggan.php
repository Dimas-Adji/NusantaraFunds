<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_transaksi_pending_insert');

        Schema::dropIfExists('hutang_pelanggan');
    }

    public function down(): void
    {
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
    }
};
