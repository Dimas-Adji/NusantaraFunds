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
        Schema::create('modal_usaha', function (Blueprint $table) {
            $table->id();
            $table->decimal('jumlah_modal', 12, 2)->default(5000000.00); // 5 juta
            $table->decimal('modal_terpakai', 12, 2)->default(0.00);
            $table->decimal('sisa_modal', 12, 2)->virtualAs('jumlah_modal - modal_terpakai');
            $table->string('keterangan')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->timestamps();
            
            $table->foreign('id_manajer_input')->references('id_user')->on('user')->onDelete('set null');
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modal_usaha');
    }
};
