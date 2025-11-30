<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan_shift', function (Blueprint $table) {
            $table->uuid('id_karyawan');
            $table->uuid('id_shift');
            $table->date('tanggal');
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            
            $table->primary(['id_karyawan', 'id_shift', 'tanggal']);
            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan');
            $table->foreign('id_shift')->references('id_shift')->on('shift_karyawan');
            $table->foreign('id_manajer_input')->references('id_user')->on('user');
            $table->foreign('id_manajer_update')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan_shift');
    }
};
