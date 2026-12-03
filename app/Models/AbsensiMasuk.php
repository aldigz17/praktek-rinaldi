<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiMasuk extends Model
{
    protected $table = 'absensi_masuk';

    protected $fillable = [
        'siswa_id',
        'tanggal',
        'jam_masuk',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}