<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataSampah extends Model
{
    protected $table = 'data_sampah';
    protected $primaryKey = 'id_sampah';

    protected $fillable = [
        'id_rombel',
        'tanggal',
        'residu_gram',
        'organik_gram',
        'anorganik_gram',
        'created_by',
    ];

    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'id_rombel', 'id_rombel');
    }
}