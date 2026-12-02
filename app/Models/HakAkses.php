<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HakAkses extends Model
{
    protected $table = 'hak_akses';
    protected $primaryKey = 'id_hak';
    protected $fillable = ['nama_hak'];

    public function users()
    {
        return $this->hasMany(User::class, 'id_hak', 'id_hak');
    }
}