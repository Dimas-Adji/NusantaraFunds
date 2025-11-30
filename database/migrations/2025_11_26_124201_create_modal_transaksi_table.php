<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modal_transaksi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->datetime('tanggal');
            $table->string('tipe');
            $table->enum('arah', ['masuk', 'keluar']);
            $table->decimal('jumlah', 12, 2);
            $table->text('keterangan')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->uuid('id_pengeluaran')->nullable();
            $table->uuid('id_pembelian')->nullable();
            $table->uuid('id_gaji_bulanan')->nullable();
            $table->uuid('id_pembagian_laba')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            
            // Foreign keys hanya untuk tabel yang sudah ada
            $table->foreign('id_pengeluaran')->references('id_pengeluaran')->on('pengeluaran');
            $table->foreign('id_manajer_input')->references('id_user')->on('user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modal_transaksi');
    }
};
