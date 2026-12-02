<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    protected $fillable = ['id_user', 'id_rombel', 'nama_siswa', 'nis'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'id_rombel', 'id_rombel');
    }

    public function petugasKokurikuler()
    {
        return $this->hasOne(PetugasKokurikuler::class, 'id_siswa', 'id_siswa');
    }
}