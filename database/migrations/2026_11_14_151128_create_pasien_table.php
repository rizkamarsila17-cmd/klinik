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
        Schema::create('pasien', function (Blueprint $table) {
            $table->id('id_pasien');
            $table->string('no_RM')->unique();
            $table->char('nik', 16)->unique();
            $table->string('nama')->index();
            $table->date('tgl_lahir');
            $table->string('jenis_pasien')->default('umum');
            $table->string('password')->nullable();
            $table->boolean('wajib_gpassword')->default(false);
            $table->string('email')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasien');
    }
};
