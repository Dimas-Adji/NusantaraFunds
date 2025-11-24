<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_pendapatan', function (Blueprint $table) {
            $table->string('id_kategori', 36)->primary();
            $table->string('nama_kategori', 50)->unique();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::table('pendapatan', function (Blueprint $table) {
            $table->string('id_kategori', 36)->nullable()->after('id_transaksi_detail');
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori_pendapatan')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pendapatan', function (Blueprint $table) {
            if (Schema::hasColumn('pendapatan', 'id_kategori')) {
                $table->dropForeign(['id_kategori']);
                $table->dropColumn('id_kategori');
            }
        });

        Schema::dropIfExists('kategori_pendapatan');
    }
};
