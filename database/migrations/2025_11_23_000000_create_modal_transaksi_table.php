<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('modal_transaksi', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->dateTime('tanggal')->useCurrent();
            $table->enum('tipe', ['setoran_awal', 'topup', 'dari_rekap', 'pengeluaran', 'pembelian_bahan', 'gaji']);
            $table->enum('arah', ['masuk', 'keluar']);
            $table->decimal('jumlah', 12, 2);
            $table->text('keterangan')->nullable();
            $table->string('id_pengeluaran', 36)->nullable();
            $table->string('id_pembelian', 36)->nullable();
            $table->string('id_gaji_bulanan', 36)->nullable();
            $table->string('id_pembagian_laba', 36)->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->index(['tipe', 'arah']);
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modal_transaksi');
    }
};
