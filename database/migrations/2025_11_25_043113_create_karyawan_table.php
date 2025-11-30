<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->uuid('id_karyawan')->primary();
            $table->string('nama', 100);
            $table->string('no_hp', 15);
            $table->string('email', 100);
            $table->text('alamat')->nullable();
            $table->string('poto_profile', 255)->nullable();
            $table->tinyInteger('status_aktif')->default(1);
            $table->uuid('id_jabatan')->nullable();
            $table->uuid('id_user')->nullable();
            $table->datetime('tanggal_bergabung')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('update_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            
            $table->foreign('id_jabatan')->references('id_jabatan')->on('jabatan');
            $table->foreign('id_user')->references('id_user')->on('user');
            $table->foreign('id_manajer_input')->references('id_user')->on('user');
            $table->foreign('id_manajer_update')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
