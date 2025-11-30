<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penggunaan_modal_bahan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('id_pembagian_laba');
            $table->datetime('tanggal_penggunaan');
            $table->decimal('jumlah_digunakan', 12, 2);
            $table->text('keterangan')->nullable();
            $table->uuid('id_pembelian_bahan')->nullable();
            
            $table->foreign('id_pembagian_laba')->references('id')->on('pembagian_laba');
            $table->foreign('id_pembelian_bahan')->references('id_pembelian')->on('pembelian_bahan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan_modal_bahan');
    }
};
