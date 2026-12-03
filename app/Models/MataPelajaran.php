<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
    ];

    public function jadwal()
    {
        return $this->hasMany(JadwalMengajar::class, 'mata_pelajaran_id');
    }
}