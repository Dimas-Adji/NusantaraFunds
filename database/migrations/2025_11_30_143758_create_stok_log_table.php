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
        Schema::create('stok_log', function (Blueprint $table) {
            $table->uuid('id_stok_log')->primary();
            $table->uuid('id_bahan');
            $table->string('tipe_transaksi', 50); // penggunaan, penambahan, adjustment
            $table->decimal('jumlah_perubahan', 10, 2);
            $table->decimal('stok_sebelum', 10, 2);
            $table->decimal('stok_sesudah', 10, 2);
            $table->datetime('tanggal_transaksi');
            $table->uuid('referensi_id')->nullable(); // ID dari transaksi terkait
            $table->string('referensi_tipe', 50)->nullable(); // penggunaan_bahan, penambahan_manual, etc
            $table->text('keterangan')->nullable();
            $table->string('id_user_input', 20)->nullable();
            $table->timestamps();

            // Indexes
            $table->index('id_bahan');
            $table->index('tipe_transaksi');
            $table->index('tanggal_transaksi');
            $table->index(['referensi_tipe', 'referensi_id']);
            $table->index('id_user_input');

            // Foreign keys
            $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku')->onDelete('cascade');
            $table->foreign('id_user_input')->references('id_user')->on('user')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_log');
    }
};
