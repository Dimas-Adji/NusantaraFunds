<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian_bahan', function (Blueprint $table) {
            $table->string('id_transaksi_pembelian', 36)->nullable()->after('id_pembelian');
            $table->index('id_transaksi_pembelian');
        });

        DB::table('pembelian_bahan')
            ->whereNull('id_transaksi_pembelian')
            ->update(['id_transaksi_pembelian' => DB::raw('id_pembelian')]);
    }

    public function down(): void
    {
        Schema::table('pembelian_bahan', function (Blueprint $table) {
            $table->dropIndex('pembelian_bahan_id_transaksi_pembelian_index');
            $table->dropColumn('id_transaksi_pembelian');
        });
    }
};
