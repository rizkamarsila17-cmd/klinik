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
        Schema::create('b_obat', function (Blueprint $table) {
            $table->id('id_batch');
            $table->foreignId('id_obat')->constrained('obat', 'id_obat')->cascadeOnDelete();
            $table->string('no_batch')->unique();
            $table->date('tgl_kadaluarsa');
            $table->unsignedInteger('jumlah_masuk');
            $table->unsignedInteger('stok_sisa');
            $table->string('no_faktur')->nullable();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->timestamps();

            $table->index(['id_obat', 'tgl_kadaluarsa']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('b_obat');
    }
};
