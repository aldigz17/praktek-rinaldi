<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiAbsensi extends Model
{
    protected $table = 'sesi_absensi';

    protected $fillable = [
        'kelas_id',
        'admin_id',
        'guru_id',
        'mata_pelajaran_id',
        'token',
        'mulai_at',
        'selesai_at',
        'status',
    ];

    protected $casts = [
        'mulai_at' => 'datetime',
        'selesai_at' => 'datetime',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(
            MataPelajaran::class,
            'mata_pelajaran_id'
        );
    }

    public function absensi()
    {
        return $this->hasMany(
            AbsensiSiswa::class,
            'sesi_absensi_id'
        );
    }
}
