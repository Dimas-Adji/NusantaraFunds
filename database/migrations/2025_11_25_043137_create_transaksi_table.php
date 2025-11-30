<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->uuid('id_transaksi')->primary();
            $table->datetime('tanggal');
            $table->uuid('id_kasir');
            $table->decimal('total_sebelum_diskon', 10, 2);
            $table->decimal('diskon_total', 10, 2)->default(0.00);
            $table->decimal('total_bayar', 10, 2);
            $table->string('metode_pembayaran', 50);
            $table->enum('status_pembayaran', ['cash', 'lunas']);
            $table->uuid('id_pelanggan')->nullable();
            $table->tinyInteger('is_deleted')->default(0);
            
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan');
            $table->foreign('id_kasir')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
