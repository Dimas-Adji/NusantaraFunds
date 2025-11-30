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
        Schema::create('pengeluaran_modal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_modal_usaha');
            $table->decimal('jumlah', 12, 2);
            $table->string('keterangan');
            $table->date('tanggal_pengeluaran');
            $table->enum('tipe', ['operasional', 'darurat', 'investasi'])->default('operasional');
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->timestamps();
            
            $table->foreign('id_modal_usaha')->references('id')->on('modal_usaha')->onDelete('cascade');
            $table->foreign('id_manajer_input')->references('id_user')->on('user')->onDelete('set null');
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->onDelete('set null');
            
            // Index untuk mempercepat query per 3 bulan
            $table->index(['id_modal_usaha', 'tanggal_pengeluaran']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengeluaran_modal');
    }
};
