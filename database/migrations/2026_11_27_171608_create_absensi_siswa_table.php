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
       Schema::create('absensi_siswa', function (Blueprint $table) {
    $table->id();

    $table->foreignId('sesi_absensi_id')
          ->constrained('sesi_absensi')
          ->onDelete('cascade');

    $table->foreignId('siswa_id')
          ->constrained('siswa')
          ->onDelete('cascade');

    $table->string('status')->default('hadir');
    $table->dateTime('waktu_absen')->nullable();
    $table->string('foto_path')->nullable();
    $table->text('keterangan')->nullable();

    $table->unique(['sesi_absensi_id', 'siswa_id']);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi_siswa');
    }
};
