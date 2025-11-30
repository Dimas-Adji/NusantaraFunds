<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembagian_laba', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('id_rekap_laba_rugi');
            $table->decimal('untuk_owner', 12, 2);
            $table->decimal('untuk_manajer', 12, 2);
            $table->decimal('untuk_cadangan', 12, 2);
            $table->decimal('untuk_modal_bahan', 12, 2);
            $table->enum('status_pembagian', ['draft', 'final']);
            $table->uuid('id_manajer')->nullable();
            
            $table->foreign('id_rekap_laba_rugi')->references('id')->on('rekap_laba_rugi');
            $table->foreign('id_manajer')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembagian_laba');
    }
};
