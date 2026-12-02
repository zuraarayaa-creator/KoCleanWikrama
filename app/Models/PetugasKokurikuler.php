<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetugasKokurikuler extends Model
{
    protected $table = 'petugas_kokurikuler';
    protected $primaryKey = 'id_petugas';

    protected $fillable = [
        'id_siswa',
        'id_rombel',
        'nama_petugas',
    ];

    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'id_rombel', 'id_rombel');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}