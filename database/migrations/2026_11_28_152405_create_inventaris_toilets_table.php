<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaris_toilet', function (Blueprint $table) {
            $table->id('id_inventaris');
            $table->foreignId('id_lokasi')->constrained('lokasi_toilet', 'id_lokasi')->cascadeOnDelete();
            $table->foreignId('id_barang')->constrained('barang', 'id_barang')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->string('kondisi', 50);
            $table->text('keterangan')->nullable();
            $table->date('tanggal_cek');
            $table->foreignId('created_by')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaris_toilet');
    }
};