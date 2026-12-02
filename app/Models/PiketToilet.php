<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PiketToilet extends Model
{
    protected $table = 'piket_toilet';
    protected $primaryKey = 'id_piket';

    protected $fillable = [
        'id_petugas',
        'id_lokasi',
        'tanggal',
        'status',
        'keterangan',
        'created_by',
    ];

    public function petugas()
    {
        return $this->belongsTo(PetugasKokurikuler::class, 'id_petugas', 'id_petugas');
    }

    public function lokasi()
    {
        return $this->belongsTo(LokasiToilet::class, 'id_lokasi', 'id_lokasi');
    }
}