<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalMengajar;
use Illuminate\Support\Facades\Auth;

class JadwalMengajarController extends Controller
{
    public function index()
    {
        $jadwal = JadwalMengajar::with([
            'guru',
            'mataPelajaran',
            'kelas'
        ])
        ->where('guru_id', Auth::id())
        ->orderByRaw("
            FIELD(
                hari,
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu'
            )
        ")
        ->orderBy('jam_mulai')
        ->get();

        return view('guru-mapel.jadwal.index', compact('jadwal'));
    }
}