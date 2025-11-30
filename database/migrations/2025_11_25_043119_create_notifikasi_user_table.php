<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi_user', function (Blueprint $table) {
            $table->uuid('id_notifikasi')->primary();
            $table->uuid('id_user');
            $table->string('judul', 100);
            $table->text('pesan');
            $table->enum('tipe', ['info', 'success', 'warning', 'error']);
            $table->datetime('tanggal_dibuat')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->tinyInteger('status_dibaca')->default(0);
            $table->datetime('tanggal_dibaca')->nullable();
            
            $table->foreign('id_user')->references('id_user')->on('user');
            $table->index(['id_user', 'status_dibaca']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi_user');
    }
};
