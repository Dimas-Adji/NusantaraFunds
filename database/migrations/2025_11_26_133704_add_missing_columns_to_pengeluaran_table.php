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
        Schema::table('pengeluaran', function (Blueprint $table) {
            $table->string('nama_pengeluaran')->after('id_kategori');
            $table->date('tanggal_terjadi')->after('tanggal');
            $table->string('foto_bukti')->nullable()->after('keterangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengeluaran', function (Blueprint $table) {
            $table->dropColumn(['nama_pengeluaran', 'tanggal_terjadi', 'foto_bukti']);
        });
    }
};
