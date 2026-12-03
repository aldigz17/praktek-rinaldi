<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $jumlahSiswa = Siswa::count();

        $jumlahKelas = Kelas::count();

        $jumlahGuru = User::whereIn('role', [
            'guru_piket',
            'guru_mapel'
        ])->count();

        return view('admin.dashboard', compact(
            'jumlahSiswa',
            'jumlahKelas',
            'jumlahGuru'
        ));
    }
}