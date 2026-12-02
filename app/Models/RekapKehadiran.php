<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapKehadiran extends Model
{
    protected $table = 'rekap_kehadiran';
    protected $primaryKey = 'id_rekap';
    protected $fillable = [
        'id_siswa',
        'id_rombel',
        'jenis_kegiatan',
        'tanggal',
        'konfirmasi',
        'kegiatan_dilakukan',
        'created_by',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'id_rombel', 'id_rombel');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }
}