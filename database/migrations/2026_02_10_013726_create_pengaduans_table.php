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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->date('tgl_pengaduan');
            $table->string('nama_siswa');
            $table->integer('id_siswa');
            $table->integer('id_kategori');
            $table->text('isi_laporan');
            $table->text('tanggapan')->nullable();
            $table->string('foto')->nullable();
            $table->enum('status',['Menunggu','Proses','Selesai'])->default('Menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
