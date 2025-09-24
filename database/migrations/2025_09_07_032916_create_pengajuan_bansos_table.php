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
        Schema::create('pengajuan_bansos', function (Blueprint $table) {
            $table->id();
            $table->string('id_pengguna', 11);
            $table->string('nama', 35);
            $table->string('nik', 35);
            $table->string('nisn', 20);
            $table->string('jenis_kelamin', 20);
            $table->string('tempat_lahir', 100);
            $table->string('tgl_lahir', 15);
            $table->string('alamat');
            $table->string('nama_sekolah');
            $table->string('alamat_sekolah');
            $table->string('id_kategori_bansos', 11);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_bansos');
    }
};
