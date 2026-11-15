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
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id('id_kunjungan');
            $table->foreignId('id_pasien')->constrained('pasien', 'id_pasien');
            $table->foreignId('id_poli')->constrained('poli', 'id_poli');
            $table->foreignId('id_dokter')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->date('tanggal');
            $table->unsignedInteger('no_urut');
            $table->string('no_antrian');
            $table->string('jenis_pasien');
            $table->string('status')->default('menunggu');
            $table->text('diagnosis')->nullable();
            $table->unsignedInteger('biaya_konsultasi')->default(0);
            $table->timestamps();

            $table->unique(['id_poli', 'tanggal', 'no_urut']);
            $table->index(['id_pasien', 'tanggal', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
