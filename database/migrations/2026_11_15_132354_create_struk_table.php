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
        Schema::create('struk', function (Blueprint $table) {
            $table->id('id_struk');
            $table->foreignId('id_kunjungan')->unique()->constrained('kunjungan', 'id_kunjungan')->cascadeOnDelete();
            $table->unsignedInteger('total_konsultasi');
            $table->unsignedInteger('total_obat');
            $table->unsignedInteger('total_bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('struk');
    }
};
