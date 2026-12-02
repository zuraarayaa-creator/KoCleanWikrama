<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiToilet extends Model
{
    protected $table = 'lokasi_toilet';
    protected $primaryKey = 'id_lokasi';
    protected $fillable = ['nama_lokasi', 'keterangan'];

    public function piketToilets()
    {
        return $this->hasMany(PiketToilet::class, 'id_lokasi', 'id_lokasi');
    }

    public function inventarisToilets()
    {
        return $this->hasMany(InventarisToilet::class, 'id_lokasi', 'id_lokasi');
    }
}