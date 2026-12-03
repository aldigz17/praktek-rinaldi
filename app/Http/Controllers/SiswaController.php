<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with(['kelas', 'user'])->latest()->get();
        return view('admin.siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'nis' => 'required|unique:siswa,nis|max:30',
            'password' => 'required|min:6',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $user = User::create([
            'name' => $request->nama,
            'email' => null,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        $user->password_display = Crypt::encryptString($request->password);
        $user->save();

        Siswa::create([
            'user_id' => $user->id,
            'kelas_id' => $request->kelas_id,
            'nis' => $request->nis,
        ]);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user;

        if (!$user) {
            abort(404, 'Akun siswa tidak ditemukan.');
        }

        $user->password = Hash::make($request->password);
        $user->password_display = Crypt::encryptString($request->password);
        $user->save();

        return back()->with('success', 'Sandi siswa berhasil direset!');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user;

        $siswa->delete();

        if ($user) {
            $user->delete();
        }

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus!');
    }
}