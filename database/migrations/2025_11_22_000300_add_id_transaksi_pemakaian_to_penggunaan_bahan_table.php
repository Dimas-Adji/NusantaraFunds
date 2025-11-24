<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penggunaan_bahan', function (Blueprint $table) {
            $table->string('id_transaksi_pemakaian', 36)->nullable()->after('id_penggunaan');
            $table->index('id_transaksi_pemakaian');
        });

        DB::table('penggunaan_bahan')
            ->whereNull('id_transaksi_pemakaian')
            ->update(['id_transaksi_pemakaian' => DB::raw('id_penggunaan')]);
    }

    public function down(): void
    {
        Schema::table('penggunaan_bahan', function (Blueprint $table) {
            $table->dropIndex('penggunaan_bahan_id_transaksi_pemakaian_index');
            $table->dropColumn('id_transaksi_pemakaian');
        });
    }
};
