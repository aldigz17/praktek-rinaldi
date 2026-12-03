<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // LOGIN ADMIN, GURU PIKET, DAN GURU MAPEL
    public function loginGuru(Request $request)
    {
        $request->validate([
            'role' => ['required', Rule::in(['admin', 'guru_piket', 'guru_mapel'])],
            'name' => 'required',
            'nip' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('name', $request->name)
            ->where('nip', $request->nip)
            ->where('role', $request->role)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'login' => 'Nama, NIP, jabatan, atau password salah.'
            ])->withInput($request->only('name', 'role'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($user->role === 'guru_piket') {
            return redirect('/guru-piket/dashboard');
        }

        if ($user->role === 'guru_mapel') {
            return redirect('/guru-mapel/dashboard');
        }

        Auth::logout();

        return redirect('/');
    }

    // LOGIN SISWA
    public function loginSiswa(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nis' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('name', $request->name)
            ->where('role', 'siswa')
            ->whereHas('siswa', function ($query) use ($request) {
                $query->where('nis', $request->nis);
            })
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect('/siswa/dashboard');
        }

        return back()->withErrors([
            'login' => 'Nama, NIS, atau password salah.'
        ])->onlyInput('name');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}