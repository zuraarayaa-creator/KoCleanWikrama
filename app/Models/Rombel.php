<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    protected $table = 'rombel';
    protected $primaryKey = 'id_rombel';
    protected $fillable = ['nama_rombel'];

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'id_rombel', 'id_rombel');
    }

    public function dataSampahs()
    {
        return $this->hasMany(DataSampah::class, 'id_rombel', 'id_rombel');
    }
}