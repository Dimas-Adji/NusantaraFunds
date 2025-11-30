<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop the enum column and recreate it without 'hutang'
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn('status_pembayaran');
        });
        
        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('status_pembayaran', ['cash', 'lunas'])->default('cash')->after('metode_pembayaran');
        });
    }

    public function down(): void
    {
        // Rollback: add 'hutang' back to the enum
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn('status_pembayaran');
        });
        
        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('status_pembayaran', ['cash', 'hutang', 'lunas'])->default('cash')->after('metode_pembayaran');
        });
    }
};
