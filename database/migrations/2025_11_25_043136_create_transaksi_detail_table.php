<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_detail', function (Blueprint $table) {
            $table->uuid('id_detail')->primary();
            $table->uuid('id_transaksi');
            $table->uuid('id_menu');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('diskon_menu', 10, 2)->default(0.00);
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            
            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi');
            $table->foreign('id_menu')->references('id_menu')->on('menu');
            $table->foreign('id_manajer_input')->references('id_user')->on('user');
            $table->foreign('id_manajer_update')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_detail');
    }
};
