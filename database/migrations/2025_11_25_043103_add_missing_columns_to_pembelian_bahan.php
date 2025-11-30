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
        Schema::table('pembelian_bahan', function (Blueprint $table) {
            // Tambah kolom yang hilang jika belum ada
            if (!Schema::hasColumn('pembelian_bahan', 'id_transaksi_pembelian')) {
                $table->uuid('id_transaksi_pembelian')->nullable()->after('id_pembelian');
                $table->index('id_transaksi_pembelian');
            }
            if (!Schema::hasColumn('pembelian_bahan', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('total_harga');
            }
            if (!Schema::hasColumn('pembelian_bahan', 'foto_bahan')) {
                $table->string('foto_bahan')->nullable()->after('keterangan');
            }
            if (!Schema::hasColumn('pembelian_bahan', 'foto_bukti')) {
                $table->string('foto_bukti')->nullable()->after('foto_bahan');
            }
            if (!Schema::hasColumn('pembelian_bahan', 'tanggal_terjadi')) {
                $table->datetime('tanggal_terjadi')->nullable()->after('foto_bukti');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembelian_bahan', function (Blueprint $table) {
            $table->dropIndex(['id_transaksi_pembelian']);
            $table->dropColumn([
                'id_transaksi_pembelian',
                'keterangan',
                'foto_bahan',
                'foto_bukti',
                'tanggal_terjadi'
            ]);
        });
    }
};
