<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    // Menampilkan daftar kelas
    public function index()
    {
        $kelas = Kelas::latest()->get();

        return view('admin.kelas.index', compact('kelas'));
    }

    // Menampilkan halaman tambah kelas
    public function create()
    {
        return view('admin.kelas.create');
    }

    // Menyimpan kelas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|max:100',
            'jurusan' => 'required|max:100',
            'tingkat' => 'required|max:20',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'jurusan' => $request->jurusan,
            'tingkat' => $request->tingkat,
        ]);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan!');
    }

    // Menghapus kelas
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        $kelas->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus!');
    }
}