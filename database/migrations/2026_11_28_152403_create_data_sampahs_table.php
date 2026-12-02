<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_sampah', function (Blueprint $table) {
            $table->id('id_sampah');
            $table->foreignId('id_rombel')->constrained('rombel', 'id_rombel')->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('residu_gram', 10, 2)->default(0);
            $table->decimal('organik_gram', 10, 2)->default(0);
            $table->decimal('anorganik_gram', 10, 2)->default(0);
            $table->foreignId('created_by')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_sampah');
    }
};