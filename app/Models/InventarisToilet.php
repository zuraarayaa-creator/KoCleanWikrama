<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarisToilet extends Model
{
    protected $table = 'inventaris_toilet';
    protected $primaryKey = 'id_inventaris';

    protected $fillable = [
        'id_lokasi',
        'id_barang',
        'jumlah',
        'kondisi',
        'keterangan',
        'tanggal_cek',
        'created_by',
    ];

    public function lokasi()
    {
        return $this->belongsTo(LokasiToilet::class, 'id_lokasi', 'id_lokasi');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }
}