<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SesiAbsensiController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JadwalMengajarController;


// HALAMAN UTAMA
Route::get('/', function () {
    return view('auth.pilihan');
});


// LOGIN
Route::get('/login', function () {
    return redirect('/login/siswa');
})->name('login');

Route::get('/login/guru', function () {
    return view('auth.login-guru');
});

Route::get('/login/siswa', function () {
    return view('auth.login-siswa');
});

Route::post('/login/guru', [
    AuthController::class,
    'loginGuru'
]);

Route::post('/login/siswa', [
    AuthController::class,
    'loginSiswa'
]);


// HALAMAN SETELAH LOGIN
Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');


    // ==============================
    // GURU PIKET
    // ==============================

    Route::get('/guru-piket/dashboard', function () {
        return view('guru-piket.dashboard');
    })->name('guru-piket.dashboard');


    Route::get('/guru-piket/absensi', [
        SesiAbsensiController::class,
        'guruPiketIndex'
    ])->name('guru-piket.absensi.index');


    Route::get('/guru-piket/absensi/create', [
        SesiAbsensiController::class,
        'guruPiketCreate'
    ])->name('guru-piket.absensi.create');


    Route::post('/guru-piket/absensi', [
        SesiAbsensiController::class,
        'guruPiketStore'
    ])->name('guru-piket.absensi.store');


    Route::get('/guru-piket/absensi/{id}/qr', [
        SesiAbsensiController::class,
        'guruPiketQr'
    ])->name('guru-piket.absensi.qr');


    Route::get('/guru-piket/monitoring', [
        SesiAbsensiController::class,
        'monitoring'
    ])->name('guru-piket.monitoring');


    Route::get('/guru-piket/rekap-absensi', [
        RekapAbsensiController::class,
        'guruPiketIndex'
    ])->name('guru-piket.rekap');


    // ==============================
    // GURU MAPEL
    // ==============================

    Route::get('/guru-mapel/dashboard', function () {
        return view('guru-mapel.dashboard');
    })->name('guru-mapel.dashboard');


    Route::get('/guru-mapel/jadwal', [
        JadwalMengajarController::class,
        'index'
    ])->name('guru-mapel.jadwal');


    Route::get('/guru-mapel/absensi', [
        SesiAbsensiController::class,
        'guruMapelIndex'
    ])->name('guru-mapel.absensi.index');


    Route::get('/guru-mapel/absensi/create', [
        SesiAbsensiController::class,
        'guruMapelCreate'
    ])->name('guru-mapel.absensi.create');


    Route::post('/guru-mapel/absensi', [
        SesiAbsensiController::class,
        'guruMapelStore'
    ])->name('guru-mapel.absensi.store');


    Route::get('/guru-mapel/absensi/{id}/qr', [
        SesiAbsensiController::class,
        'guruMapelQr'
    ])->name('guru-mapel.absensi.qr');


    // REKAP ABSENSI MAPEL
    Route::get('/guru-mapel/rekap-absensi', [
        RekapAbsensiController::class,
        'guruMapelIndex'
    ])->name('guru-mapel.rekap');


    // ==============================
    // ADMIN
    // ==============================

    Route::get('/admin/dashboard', [
        AdminController::class,
        'index'
    ])->name('admin.dashboard');


    Route::get('/admin/kelas', [
        KelasController::class,
        'index'
    ])->name('admin.kelas.index');

    Route::get('/admin/kelas/create', [
        KelasController::class,
        'create'
    ])->name('admin.kelas.create');

    Route::post('/admin/kelas', [
        KelasController::class,
        'store'
    ])->name('admin.kelas.store');

    Route::delete('/admin/kelas/{id}', [
        KelasController::class,
        'destroy'
    ])->name('admin.kelas.destroy');


    Route::get('/admin/siswa', [
        SiswaController::class,
        'index'
    ])->name('admin.siswa.index');

    Route::get('/admin/siswa/create', [
        SiswaController::class,
        'create'
    ])->name('admin.siswa.create');

    Route::post('/admin/siswa', [
        SiswaController::class,
        'store'
    ])->name('admin.siswa.store');

    Route::delete('/admin/siswa/{id}', [
        SiswaController::class,
        'destroy'
    ])->name('admin.siswa.destroy');


    Route::get('/admin/guru', [
        UserController::class,
        'index'
    ])->name('admin.guru.index');

    Route::get('/admin/guru/create', [
        UserController::class,
        'create'
    ])->name('admin.guru.create');

    Route::post('/admin/guru', [
        UserController::class,
        'store'
    ])->name('admin.guru.store');

    Route::delete('/admin/guru/{id}', [
        UserController::class,
        'destroy'
    ])->name('admin.guru.destroy');


    Route::get('/admin/absensi', [
        SesiAbsensiController::class,
        'index'
    ])->name('admin.absensi.index');

    Route::get('/admin/absensi/create', [
        SesiAbsensiController::class,
        'create'
    ])->name('admin.absensi.create');

    Route::post('/admin/absensi', [
        SesiAbsensiController::class,
        'store'
    ])->name('admin.absensi.store');

    Route::get('/admin/absensi/{id}/qr', [
        SesiAbsensiController::class,
        'qr'
    ])->name('admin.absensi.qr');


    Route::get('/admin/rekap-absensi', [
        RekapAbsensiController::class,
        'index'
    ])->name('admin.absensi.rekap');

    Route::post('/admin/rekap-absensi/{siswaId}/status', [
        RekapAbsensiController::class,
        'updateStatus'
    ])->name('admin.absensi.updateStatus');


    // ==============================
    // SISWA
    // ==============================

    Route::get('/siswa/dashboard', [
        SiswaDashboardController::class,
        'index'
    ])->name('siswa.dashboard');


    Route::get('/siswa/absensi', [
        SiswaDashboardController::class,
        'absensi'
    ])->name('siswa.absensi');


    Route::get('/siswa/riwayat', [
        SiswaDashboardController::class,
        'riwayat'
    ])->name('siswa.riwayat');


    Route::get('/siswa/profil', [
        SiswaDashboardController::class,
        'profil'
    ])->name('siswa.profil');


    Route::get('/absensi/scanner', [
        SiswaDashboardController::class,
        'scanner'
    ])->name('absensi.scanner');


    Route::post('/absensi/validasi-qr', [
        SiswaDashboardController::class,
        'validasiQr'
    ])->name('absensi.validasiQr');


    Route::get('/absensi/scan/{token}', [
        SiswaDashboardController::class,
        'scan'
    ])->name('absensi.scan');


    Route::post('/absensi/simpan', [
        SiswaDashboardController::class,
        'simpan'
    ])->name('absensi.simpan');

});
