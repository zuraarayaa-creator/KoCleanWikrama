<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_kehadiran', function (Blueprint $table) {
            $table->id('id_rekap');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->cascadeOnDelete();
            $table->foreignId('id_rombel')->constrained('rombel', 'id_rombel')->cascadeOnDelete();
            $table->string('jenis_kegiatan', 50);
            $table->date('tanggal');
            $table->boolean('konfirmasi')->default(false);
            $table->text('kegiatan_dilakukan')->nullable();
            $table->foreignId('created_by')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_kehadiran');
    }
};