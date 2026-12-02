<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumentasiKebersihan extends Model
{
    protected $table = 'dokumentasi_kebersihan';
    protected $primaryKey = 'id_dokumentasi';

    protected $fillable = [
        'judul_kegiatan',
        'foto_path',
        'tanggal',
        'id_rombel',
        'catatan_deskripsi',
        'created_by',
    ];

    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'id_rombel', 'id_rombel');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }
}