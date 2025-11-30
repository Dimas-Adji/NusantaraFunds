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
        Schema::table('menu', function (Blueprint $table) {
            $table->decimal('modal_menu', 12, 2)->default(0.00)->after('harga');
            $table->decimal('harga_modal_satuan', 12, 2)->default(0.00)->after('modal_menu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->dropColumn(['modal_menu', 'harga_modal_satuan']);
        });
    }
};
