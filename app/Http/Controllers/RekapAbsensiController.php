<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SesiAbsensi;
use App\Models\AbsensiSiswa;
use App\Models\MataPelajaran;
use App\Models\JadwalMengajar;

class RekapAbsensiController extends Controller
{
    // REKAP ABSENSI ADMIN
    public function index(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();

        $tanggal = $request->tanggal ?? now()->format('Y-m-d');

        $kelasId = $request->kelas_id ?? $kelas->first()?->id;

        $daftarSesi = SesiAbsensi::with('kelas')
            ->where('kelas_id', $kelasId)
            ->whereDate('mulai_at', $tanggal)
            ->orderBy('mulai_at')
            ->get();

        $sesiId = $request->sesi_id ?? $daftarSesi->first()?->id;

        $sesiTerpilih = $daftarSesi->firstWhere('id', (int) $sesiId);

        $siswa = collect();

        if ($sesiTerpilih) {
            $siswa = Siswa::with([
                'user',
                'absensi' => function ($query) use ($sesiTerpilih) {
                    $query->where('sesi_absensi_id', $sesiTerpilih->id);
                }
            ])
            ->where('kelas_id', $kelasId)
            ->get();
        }

        return view('admin.absensi.rekap', compact(
            'kelas',
            'tanggal',
            'kelasId',
            'daftarSesi',
            'sesiId',
            'sesiTerpilih',
            'siswa'
        ));
    }


    // UPDATE STATUS ABSENSI ADMIN
    public function updateStatus(Request $request, $siswaId)
    {
        $request->validate([
            'sesi_id' => 'required|exists:sesi_absensi,id',
            'status' => 'required|in:hadir,terlambat,izin,sakit,alpa',
        ]);

        $sesi = SesiAbsensi::findOrFail($request->sesi_id);

        $siswa = Siswa::where('id', $siswaId)
            ->where('kelas_id', $sesi->kelas_id)
            ->firstOrFail();

        $absensi = AbsensiSiswa::firstOrNew([
            'sesi_absensi_id' => $sesi->id,
            'siswa_id' => $siswa->id,
        ]);

        $absensi->status = $request->status;

        if (
            in_array($request->status, ['hadir', 'terlambat']) &&
            !$absensi->waktu_absen
        ) {
            $absensi->waktu_absen = now();
        }

        $absensi->save();

        return back()->with(
            'success',
            'Status absensi berhasil diperbarui!'
        );
    }


    // REKAP ABSENSI GURU PIKET
    public function guruPiketIndex(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();

        $tanggal = $request->tanggal ?? now()->format('Y-m-d');

        $kelasId = $request->kelas_id ?? $kelas->first()?->id;

        $daftarSesi = SesiAbsensi::with('kelas')
            ->where('kelas_id', $kelasId)
            ->where('status', 'selesai')
            ->whereDate('mulai_at', $tanggal)
            ->orderBy('mulai_at')
            ->get();

        $sesiId = $request->sesi_id ?? $daftarSesi->first()?->id;

        $sesiTerpilih = $daftarSesi->firstWhere('id', (int) $sesiId);

        $siswa = collect();

        if ($sesiTerpilih) {
            $siswa = Siswa::with([
                'user',
                'absensi' => function ($query) use ($sesiTerpilih) {
                    $query->where('sesi_absensi_id', $sesiTerpilih->id);
                }
            ])
            ->where('kelas_id', $kelasId)
            ->get();
        }

        return view('guru-piket.rekap.index', compact(
            'kelas',
            'tanggal',
            'kelasId',
            'daftarSesi',
            'sesiId',
            'sesiTerpilih',
            'siswa'
        ));
    }


    // REKAP ABSENSI GURU MAPEL
    public function guruMapelIndex(Request $request)
    {
        $guruId = Auth::id();

        $tanggal = $request->tanggal ?? now()->format('Y-m-d');

        // KELAS YANG DIAJAR GURU
        $kelasIdList = JadwalMengajar::where('guru_id', $guruId)
            ->distinct()
            ->pluck('kelas_id');

        $kelas = Kelas::whereIn('id', $kelasIdList)
            ->orderBy('nama_kelas')
            ->get();

        // MATA PELAJARAN YANG DIAJAR GURU
        $mapelIdList = JadwalMengajar::where('guru_id', $guruId)
            ->distinct()
            ->pluck('mata_pelajaran_id');

        $mataPelajaran = MataPelajaran::whereIn('id', $mapelIdList)
            ->orderBy('nama_mapel')
            ->get();

        $kelasId = $request->kelas_id;

        $mapelId = $request->mata_pelajaran_id;

        // AMBIL SEMUA SESI GURU PADA TANGGAL TERPILIH
        // Sesi aktif dan selesai sama-sama ditampilkan.
        $query = SesiAbsensi::with([
            'kelas',
            'mataPelajaran'
        ])
        ->where('guru_id', $guruId)
        ->whereDate('mulai_at', $tanggal);

        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        if ($mapelId) {
            $query->where('mata_pelajaran_id', $mapelId);
        }

        $daftarSesi = $query
            ->orderBy('mulai_at')
            ->get();

        $sesiId = $request->sesi_id ?? $daftarSesi->first()?->id;

        $sesiTerpilih = $daftarSesi->firstWhere(
            'id',
            (int) $sesiId
        );

        // DATA SISWA
        $siswa = collect();

        if ($sesiTerpilih) {
            $siswa = Siswa::with([
                'user',
                'absensi' => function ($query) use ($sesiTerpilih) {
                    $query->where(
                        'sesi_absensi_id',
                        $sesiTerpilih->id
                    );
                }
            ])
            ->where('kelas_id', $sesiTerpilih->kelas_id)
            ->get();
        }

        return view('guru-mapel.rekap.index', compact(
            'kelas',
            'mataPelajaran',
            'tanggal',
            'kelasId',
            'mapelId',
            'daftarSesi',
            'sesiId',
            'sesiTerpilih',
            'siswa'
        ));
    }
}
