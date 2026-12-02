<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('piket_toilet', function (Blueprint $table) {
            $table->id('id_piket');
            $table->foreignId('id_petugas')->constrained('petugas_kokurikuler', 'id_petugas')->cascadeOnDelete();
            $table->foreignId('id_lokasi')->constrained('lokasi_toilet', 'id_lokasi')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('status', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('piket_toilet');
    }
};