<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->uuid('id_user')->primary();
            $table->string('nama_depan', 50);
            $table->string('nama_belakang', 50);
            $table->string('no_hp', 15);
            $table->string('email', 100);
            $table->string('username', 50);
            $table->string('password');
            $table->string('google_id')->nullable();
            $table->enum('role', ['admin', 'owner', 'manajer', 'kasir']);
            $table->enum('status_verifikasi', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('alasan_penolakan')->nullable();
            $table->datetime('tanggal_verifikasi')->nullable();
            $table->uuid('id_admin_verifikasi')->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->datetime('tanggal_daftar')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->string('remember_token', 64)->nullable();
            $table->datetime('token_expiry')->nullable();
            $table->datetime('email_verified_at')->nullable();
            $table->tinyInteger('is_deleted')->default(0);
            
            $table->index(['id_user']);
            $table->index(['email']);
            $table->index(['username']);
            $table->index(['status_verifikasi']);
            $table->index(['role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
