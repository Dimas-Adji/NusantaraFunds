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
            // Check if column already exists before adding it
            if (!Schema::hasColumn('pengeluaran', 'id_transaksi_pembelian')) {
                $table->uuid('id_transaksi_pembelian')->nullable()->after('id_kategori');
                
                // Tambah index untuk id_transaksi_pembelian
                $table->index('id_transaksi_pembelian');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengeluaran', function (Blueprint $table) {
            $table->dropIndex(['id_transaksi_pembelian']);
            $table->dropColumn('id_transaksi_pembelian');
        });
    }
};
