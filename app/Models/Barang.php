<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    protected $fillable = ['nama_barang'];

    public function inventarisToilets()
    {
        return $this->hasMany(InventarisToilet::class, 'id_barang', 'id_barang');
    }
}