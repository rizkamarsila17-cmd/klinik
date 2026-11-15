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
        Schema::create('resep_item', function (Blueprint $table) {
            $table->id('id_resepitem');
            $table->foreignId('id_kunjungan')->constrained('kunjungan', 'id_kunjungan')->cascadeOnDelete();
            $table->foreignId('id_obat')->constrained('obat', 'id_obat');
            $table->unsignedInteger('jumlah');
            $table->string('aturan_pakai')->nullable();
            $table->string('status_serah')->default('menunggu');
            $table->unsignedInteger('harga_satuan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resep_item');
    }
};
