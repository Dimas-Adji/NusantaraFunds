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
        Schema::create('pembelian_bahan_modal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_modal_usaha');
            $table->uuid('id_bahan');
            $table->decimal('jumlah', 12, 2);
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('total_harga', 12, 2);
            $table->date('tanggal_pembelian');
            $table->string('supplier')->nullable();
            $table->text('keterangan')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->timestamps();
            
            $table->foreign('id_modal_usaha')->references('id')->on('modal_usaha')->onDelete('cascade');
            $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku')->onDelete('cascade');
            $table->foreign('id_manajer_input')->references('id_user')->on('user')->onDelete('set null');
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->onDelete('set null');
            
            // Index untuk mempercepat query per 3 bulan
            $table->index(['id_modal_usaha', 'tanggal_pembelian']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian_bahan_modal');
    }
};
