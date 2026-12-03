<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\SesiAbsensi;
use App\Models\AbsensiSiswa;
use App\Models\AbsensiMasuk;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class SiswaDashboardController extends Controller
{
    // DASHBOARD SISWA
    public function index()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        // ABSENSI MASUK SEKOLAH
        $absensiMasuk = AbsensiMasuk::where('siswa_id', $siswa->id)
            ->whereDate('tanggal', today())
            ->first();

        // AMBIL SESI ABSENSI MASUK DARI GURU PIKET
        $sesiMasuk = SesiAbsensi::with('kelas')
            ->where('kelas_id', $siswa->kelas_id)
            ->whereNull('mata_pelajaran_id')
            ->where('status', 'aktif')
            ->where('mulai_at', '<=', now())
            ->where('selesai_at', '>=', now())
            ->latest()
            ->first();

        // BUAT QR CODE ABSENSI MASUK
        $qrMasuk = null;

        if ($sesiMasuk) {
            $url = rtrim(config('app.url'), '/')
                . '/absensi/scan/'
                . $sesiMasuk->token;

            $result = (new Builder(
                writer: new PngWriter(),
                data: $url,
                size: 250,
                margin: 10
            ))->build();

            $qrMasuk = $result->getDataUri();
        }

        // AMBIL SESI ABSENSI MATA PELAJARAN
        $sesi = SesiAbsensi::with('kelas')
            ->where('kelas_id', $siswa->kelas_id)
            ->whereNotNull('mata_pelajaran_id')
            ->where('status', 'aktif')
            ->where('mulai_at', '<=', now())
            ->where('selesai_at', '>=', now())
            ->orderBy('mulai_at')
            ->get();

        foreach ($sesi as $item) {
            $item->sudahAbsen = AbsensiSiswa::where(
                'sesi_absensi_id',
                $item->id
            )
                ->where('siswa_id', $siswa->id)
                ->exists();
        }

        return view('siswa.dashboard', compact(
            'siswa',
            'absensiMasuk',
            'sesiMasuk',
            'qrMasuk',
            'sesi'
        ));
    }


    // HALAMAN ABSENSI QR CODE
    public function absensi()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $sesi = SesiAbsensi::with('kelas')
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')
            ->whereNotNull('mata_pelajaran_id')
            ->where('mulai_at', '<=', now())
            ->where('selesai_at', '>=', now())
            ->orderBy('mulai_at')
            ->get();

        foreach ($sesi as $item) {
            $url = rtrim(config('app.url'), '/')
                . '/absensi/scan/'
                . $item->token;

            $result = (new Builder(
                writer: new PngWriter(),
                data: $url,
                size: 250,
                margin: 10
            ))->build();

            $item->qrCode = $result->getDataUri();

            $item->sudahAbsen = AbsensiSiswa::where(
                'sesi_absensi_id',
                $item->id
            )
                ->where('siswa_id', $siswa->id)
                ->exists();
        }

        return view('siswa.absensi.index', compact('siswa', 'sesi'));
    }


    // RIWAYAT ABSENSI SISWA
    public function riwayat()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $riwayat = AbsensiSiswa::with('sesi.kelas')
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('waktu_absen')
            ->paginate(10);

        return view('siswa.riwayat', compact('siswa', 'riwayat'));
    }


    // PROFIL SAYA
    public function profil()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $siswa->load(['user', 'kelas']);

        return view('siswa.profil', compact('siswa'));
    }


    // HALAMAN SCANNER QR
    public function scanner()
    {
        if (!Auth::user()->siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        return view('siswa.absensi.scanner');
    }


    // VALIDASI QR
    public function validasiQr(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string|max:2000',
        ]);

        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return response()->json([
                'message' => 'Data siswa tidak ditemukan.'
            ], 403);
        }

        $qrData = $request->qr_data;

        $path = parse_url($qrData, PHP_URL_PATH);
        $segments = explode('/', trim($path ?? $qrData, '/'));
        $token = end($segments);

        $sesi = SesiAbsensi::where('token', $token)
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')
            ->where('mulai_at', '<=', now())
            ->where('selesai_at', '>=', now())
            ->first();

        if (!$sesi) {
            return response()->json([
                'message' => 'QR tidak valid atau jadwal absensi sudah berakhir.'
            ], 422);
        }

        // CEK ABSENSI BERDASARKAN JENIS SESI
        if (is_null($sesi->mata_pelajaran_id)) {

            // ABSENSI MASUK SEKOLAH
            $sudahAbsen = AbsensiMasuk::where(
                'siswa_id',
                $siswa->id
            )
                ->whereDate('tanggal', today())
                ->exists();

        } else {

            // ABSENSI MATA PELAJARAN
            $sudahAbsen = AbsensiSiswa::where(
                'sesi_absensi_id',
                $sesi->id
            )
                ->where('siswa_id', $siswa->id)
                ->exists();
        }

        if ($sudahAbsen) {
            return response()->json([
                'message' => 'Kamu sudah melakukan absensi.'
            ], 409);
        }

        session([
            'qr_validated_' . $siswa->id => $sesi->token
        ]);

        return response()->json([
            'success' => true,
            'message' => 'QR berhasil divalidasi.',
            'redirect' => route('absensi.scan', $sesi->token)
        ]);
    }


    // HALAMAN VERIFIKASI ABSENSI
    public function scan($token)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        if (session('qr_validated_' . $siswa->id) !== $token) {
            return redirect()->route('absensi.scanner')
                ->with('error', 'Silakan scan QR terlebih dahulu.');
        }

        $sesi = SesiAbsensi::where('token', $token)
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')
            ->where('mulai_at', '<=', now())
            ->where('selesai_at', '>=', now())
            ->first();

        if (!$sesi) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Sesi absensi sudah berakhir.');
        }

        // CEK ABSENSI BERDASARKAN JENIS SESI
        if (is_null($sesi->mata_pelajaran_id)) {

            $sudahAbsen = AbsensiMasuk::where(
                'siswa_id',
                $siswa->id
            )
                ->whereDate('tanggal', today())
                ->exists();

        } else {

            $sudahAbsen = AbsensiSiswa::where(
                'sesi_absensi_id',
                $sesi->id
            )
                ->where('siswa_id', $siswa->id)
                ->exists();
        }

        if ($sudahAbsen) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Kamu sudah melakukan absensi.');
        }

        return view('siswa.absensi.scan', compact('sesi'));
    }


    // SIMPAN ABSENSI
    public function simpan(Request $request)
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return response()->json([
                'message' => 'Data siswa tidak ditemukan.'
            ], 403);
        }

        // VALIDASI TOKEN
        $validator = validator($request->all(), [
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first()
            ], 422);
        }

        // PASTIKAN QR SUDAH DIVALIDASI
        if (session('qr_validated_' . $siswa->id) !== $request->token) {
            return response()->json([
                'message' => 'Silakan scan QR terlebih dahulu.'
            ], 403);
        }

        // CARI SESI ABSENSI
        $sesi = SesiAbsensi::where('token', $request->token)
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'aktif')
            ->where('mulai_at', '<=', now())
            ->where('selesai_at', '>=', now())
            ->first();

        if (!$sesi) {
            return response()->json([
                'message' => 'Sesi absensi tidak valid atau sudah berakhir.'
            ], 422);
        }

        // BEDAKAN GURU PIKET DAN GURU MAPEL
        $absensiPiket = is_null($sesi->mata_pelajaran_id);

        // GURU PIKET WAJIB FOTO
        if ($absensiPiket && !$request->hasFile('foto')) {
            return response()->json([
                'message' => 'Foto wajib diambil untuk absensi masuk sekolah.'
            ], 422);
        }

        // VALIDASI FOTO JIKA DIKIRIM
        if ($request->hasFile('foto')) {
            $validatorFoto = validator($request->all(), [
                'foto' => 'image|mimes:jpg,jpeg,png|max:5120',
            ]);

            if ($validatorFoto->fails()) {
                return response()->json([
                    'message' => $validatorFoto->errors()->first()
                ], 422);
            }
        }

        // CEK ABSENSI GANDA
        if ($absensiPiket) {

            $sudahAbsen = AbsensiMasuk::where(
                'siswa_id',
                $siswa->id
            )
                ->whereDate('tanggal', today())
                ->exists();

        } else {

            $sudahAbsen = AbsensiSiswa::where(
                'sesi_absensi_id',
                $sesi->id
            )
                ->where('siswa_id', $siswa->id)
                ->exists();
        }

        if ($sudahAbsen) {
            return response()->json([
                'message' => 'Kamu sudah melakukan absensi.'
            ], 409);
        }

        $fotoPath = null;

        try {

            // FOTO HANYA DIPROSES UNTUK GURU PIKET
            if ($absensiPiket) {
                $fotoPath = $request->file('foto')
                    ->store('foto-absensi', 'public');
            }

            DB::transaction(function () use (
                $sesi,
                $siswa
            ) {

                if (is_null($sesi->mata_pelajaran_id)) {

                    // ABSENSI MASUK SEKOLAH - GURU PIKET
                    AbsensiMasuk::create([
                        'siswa_id' => $siswa->id,
                        'tanggal' => today(),
                        'jam_masuk' => now()->format('H:i:s'),
                        'status' => 'hadir',
                    ]);

                } else {

                    // ABSENSI MATA PELAJARAN - GURU MAPEL
                    // TANPA FOTO
                    AbsensiSiswa::create([
                        'sesi_absensi_id' => $sesi->id,
                        'siswa_id' => $siswa->id,
                        'status' => 'hadir',
                        'waktu_absen' => now(),
                        'foto_path' => null,
                        'keterangan' => null,
                    ]);
                }
            });

            // FOTO GURU PIKET DIHAPUS SETELAH DIPROSES
            if ($absensiPiket && $fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            // HAPUS TOKEN VALIDASI SETELAH BERHASIL
            session()->forget('qr_validated_' . $siswa->id);

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil disimpan!'
            ]);

        } catch (\Throwable $e) {

            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            Log::error('Gagal menyimpan absensi: ' . $e->getMessage());

            return response()->json([
                'message' => 'Terjadi kesalahan saat menyimpan absensi.'
            ], 500);
        }
    }
}
