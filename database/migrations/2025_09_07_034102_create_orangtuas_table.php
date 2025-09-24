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
        Schema::create('orangtuas', function (Blueprint $table) {
            $table->id();
            $table->string('id_pengajuan', 11);
            $table->string('nama_ayah', 35);
            $table->string('pekerjaan_ayah', 50);
            $table->string('nama_ibu', 35);
            $table->string('pekerjaan_ibu', 50);
            $table->string('penghasilan', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orangtuas');
    }
};