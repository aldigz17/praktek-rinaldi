<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // MENAMPILKAN DATA GURU
    public function index()
    {
        $guru = User::whereIn('role', [
            'guru_piket',
            'guru_mapel'
        ])->latest()->get();

        return view('admin.guru.index', compact('guru'));
    }

    // FORM TAMBAH GURU
    public function create()
    {
        return view('admin.guru.create');
    }

    // MENYIMPAN AKUN GURU
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => [
                'required',
                'string',
                'unique:users,nip'
            ],
            'password' => 'required|string|min:6',
            'role' => [
                'required',
                Rule::in(['guru_piket', 'guru_mapel'])
            ],
        ]);

        User::create([
            'name' => $request->name,
            'nip' => $request->nip,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'email' => null,
        ]);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Akun guru berhasil ditambahkan.');
    }

    // MENGHAPUS AKUN GURU
    public function destroy($id)
    {
        $guru = User::whereIn('role', [
            'guru_piket',
            'guru_mapel'
        ])->findOrFail($id);

        $guru->delete();

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Akun guru berhasil dihapus.');
    }
}