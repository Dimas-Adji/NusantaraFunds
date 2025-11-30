<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_admin_aktivitas', function (Blueprint $table) {
            $table->uuid('id_log')->primary();
            $table->uuid('id_admin');
            $table->string('tipe_aktivitas', 50);
            $table->text('deskripsi');
            $table->uuid('id_referensi')->nullable();
            $table->datetime('tanggal_aktivitas')->default(DB::raw('CURRENT_TIMESTAMP'));
            
            $table->foreign('id_admin')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_admin_aktivitas');
    }
};
