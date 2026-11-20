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
        Schema::table('struk', function (Blueprint $table) {
            $table->string('no_struk')->nullable()->unique();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('struk', function (Blueprint $table) {
            $table->dropUnique(['no_struk']);
            $table->dropColomn('no_struk');
        });
    }
};
