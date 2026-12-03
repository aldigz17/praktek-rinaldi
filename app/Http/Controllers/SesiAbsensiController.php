<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SesiAbsensi;
use App\Models\Kelas;
use App\Models\JadwalMengajar;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;

class SesiAbsensiController extends Controller
{
    // ==============================
    // ADMIN
    // ==============================

    public function index()
    {
        $sesi = SesiAbsensi::with('kelas')
            ->latest()
            ->get();

        return view(
            'admin.absensi.index',
            compact('sesi')
        );
    }

    public function create()
    {
        return view('admin.absensi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mulai_at' => 'required|date',
            'selesai_at' => 'required|date|after:mulai_at',
        ]);

        $semuaKelas = Kelas::all();

        if ($semuaKelas->isEmpty()) {
            return back()->withErrors([
                'kelas' => 'Belum ada kelas yang terdaftar.'
            ]);
        }

        DB::transaction(function () use ($semuaKelas, $request) {
            foreach ($semuaKelas as $kelas) {
                SesiAbsensi::create([
                    'kelas_id' => $kelas->id,
                    'admin_id' => Auth::id(),
                    'token' => Str::random(40),
                    'mulai_at' => $request->mulai_at,
                    'selesai_at' => $request->selesai_at,
                    'status' => 'aktif',
                ]);
            }
        });

        return redirect()
            ->route('admin.absensi.index')
            ->with('success', 'Jadwal absensi berhasil dibuat!');
    }

    public function qr($id)
    {
        $sesi = SesiAbsensi::with('kelas')
            ->findOrFail($id);

        $url = rtrim(config('app.url'), '/')
            . '/absensi/scan/'
            . $sesi->token;

        $result = (new Builder(
            writer: new SvgWriter(),
            data: $url,
            size: 300,
            margin: 10
        ))->build();

        $qrCode = $result->getDataUri();

        return view(
            'admin.absensi.qr',
            compact('sesi', 'qrCode')
        );
    }


    // ==============================
    // GURU PIKET
    // ==============================

    public function guruPiketIndex()
    {
        SesiAbsensi::where('status', 'aktif')
            ->where('selesai_at', '<=', now())
            ->update([
                'status' => 'selesai'
            ]);

        $sesi = SesiAbsensi::with('kelas')
            ->where('status', 'aktif')
            ->where('selesai_at', '>', now())
            ->latest()
            ->get();

        return view(
            'guru-piket.absensi.index',
            compact('sesi')
        );
    }

    public function guruPiketCreate()
    {
        $kelas = Kelas::all();

        return view(
            'guru-piket.absensi.create',
            compact('kelas')
        );
    }

    public function guruPiketStore(Request $request)
    {
        $request->validate([
            'mulai_at' => 'required|date',
            'selesai_at' => 'required|date|after:mulai_at',
        ]);

        $semuaKelas = Kelas::all();

        if ($semuaKelas->isEmpty()) {
            return back()->withErrors([
                'kelas' => 'Belum ada kelas yang terdaftar.'
            ]);
        }

        DB::transaction(function () use ($semuaKelas, $request) {
            foreach ($semuaKelas as $kelas) {
                SesiAbsensi::create([
                    'kelas_id' => $kelas->id,
                    'admin_id' => Auth::id(),
                    'token' => Str::random(40),
                    'mulai_at' => $request->mulai_at,
                    'selesai_at' => $request->selesai_at,
                    'status' => 'aktif',
                ]);
            }
        });

        return redirect()
            ->route('guru-piket.absensi.index')
            ->with('success', 'Absensi berhasil dibuat untuk semua kelas!');
    }

    public function guruPiketQr($id)
    {
        $sesi = SesiAbsensi::with('kelas')
            ->findOrFail($id);

        if ($sesi->status !== 'aktif') {
            return redirect()
                ->route('guru-piket.absensi.index')
                ->with('error', 'Absensi sudah selesai.');
        }

        if ($sesi->mulai_at->isFuture()) {
            return redirect()
                ->route('guru-piket.absensi.index')
                ->with('error', 'Absensi belum dimulai.');
        }

        if ($sesi->selesai_at->isPast()) {
            $sesi->update([
                'status' => 'selesai'
            ]);

            return redirect()
                ->route('guru-piket.absensi.index')
                ->with('error', 'Masa absensi sudah berakhir.');
        }

        $url = rtrim(config('app.url'), '/')
            . '/absensi/scan/'
            . $sesi->token;

        $result = (new Builder(
            writer: new SvgWriter(),
            data: $url,
            size: 300,
            margin: 10
        ))->build();

        $qrCode = $result->getDataUri();

        return view(
            'guru-piket.absensi.qr',
            compact('sesi', 'qrCode')
        );
    }


    // ==============================
    // ABSENSI MAPEL GURU
    // ==============================

    public function guruMapelIndex()
    {
        SesiAbsensi::where('guru_id', Auth::id())
            ->where('status', 'aktif')
            ->where('selesai_at', '<=', now())
            ->update([
                'status' => 'selesai'
            ]);

        $sesi = SesiAbsensi::with([
            'kelas',
            'mataPelajaran'
        ])
            ->where('guru_id', Auth::id())
            ->latest()
            ->get();

        return view(
            'guru-mapel.absensi.index',
            compact('sesi')
        );
    }

    public function guruMapelCreate()
    {
        $jadwal = JadwalMengajar::with([
            'kelas',
            'mataPelajaran'
        ])
            ->where('guru_id', Auth::id())
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view(
            'guru-mapel.absensi.create',
            compact('jadwal')
        );
    }

    public function guruMapelStore(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal_mengajars,id',
            'mulai_at' => 'required|date',
            'selesai_at' => 'required|date|after:mulai_at',
        ]);

        $jadwal = JadwalMengajar::with('mataPelajaran')
            ->where('id', $request->jadwal_id)
            ->where('guru_id', Auth::id())
            ->firstOrFail();

        SesiAbsensi::create([
            'kelas_id' => $jadwal->kelas_id,
            'admin_id' => Auth::id(),
            'guru_id' => Auth::id(),
            'mata_pelajaran_id' => $jadwal->mata_pelajaran_id,
            'token' => Str::random(40),
            'mulai_at' => $request->mulai_at,
            'selesai_at' => $request->selesai_at,
            'status' => 'aktif',
        ]);

        return redirect()
            ->route('guru-mapel.absensi.index')
            ->with('success', 'Absensi mata pelajaran berhasil dibuat!');
    }

    public function guruMapelQr($id)
    {
        $sesi = SesiAbsensi::with([
            'kelas',
            'mataPelajaran'
        ])
            ->where('guru_id', Auth::id())
            ->findOrFail($id);

        if ($sesi->status !== 'aktif') {
            return redirect()
                ->route('guru-mapel.absensi.index')
                ->with('error', 'Absensi sudah selesai.');
        }

        if ($sesi->mulai_at->isFuture()) {
            return redirect()
                ->route('guru-mapel.absensi.index')
                ->with('error', 'Absensi belum dimulai.');
        }

        if ($sesi->selesai_at->isPast()) {
            $sesi->update([
                'status' => 'selesai'
            ]);

            return redirect()
                ->route('guru-mapel.absensi.index')
                ->with('error', 'Masa absensi sudah berakhir.');
        }

        $url = rtrim(config('app.url'), '/')
            . '/absensi/scan/'
            . $sesi->token;

        $result = (new Builder(
            writer: new SvgWriter(),
            data: $url,
            size: 300,
            margin: 10
        ))->build();

        $qrCode = $result->getDataUri();

        return view(
            'guru-mapel.absensi.qr',
            compact('sesi', 'qrCode')
        );
    }


    // ==============================
    // MONITORING ABSENSI GURU PIKET
    // ==============================

    public function monitoring()
    {
        SesiAbsensi::where('status', 'aktif')
            ->where('selesai_at', '<=', now())
            ->update([
                'status' => 'selesai'
            ]);

        $sesi = SesiAbsensi::with([
            'kelas',
            'absensi.siswa.user'
        ])
            ->where('status', 'aktif')
            ->where('mulai_at', '<=', now())
            ->where('selesai_at', '>', now())
            ->latest()
            ->get();

        foreach ($sesi as $item) {

            $item->daftarSiswa = \App\Models\Siswa::with('user')
                ->where('kelas_id', $item->kelas_id)
                ->get();

            $item->jumlahHadir = $item->absensi
                ->unique('siswa_id')
                ->count();

            $item->jumlahSiswa = $item->daftarSiswa->count();

            $item->belumAbsen = $item->daftarSiswa->filter(
                function ($siswa) use ($item) {
                    return !$item->absensi->contains(
                        'siswa_id',
                        $siswa->id
                    );
                }
            );
        }

        return view(
            'guru-piket.monitoring.index',
            compact('sesi')
        );
    }
}
