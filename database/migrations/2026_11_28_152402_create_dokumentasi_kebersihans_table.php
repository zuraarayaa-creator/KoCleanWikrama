<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi_kebersihan', function (Blueprint $table) {
            $table->id('id_dokumentasi');
            $table->string('judul_kegiatan', 150)->nullable();
            $table->string('foto_path', 255);
            $table->date('tanggal');
            $table->foreignId('id_rombel')->nullable()->constrained('rombel', 'id_rombel')->nullOnDelete();
            $table->text('catatan_deskripsi')->nullable();
            $table->foreignId('created_by')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_kebersihan');
    }
};