<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MataPelajaran;
use App\Models\JadwalMengajar;

class GuruMapelSeeder extends Seeder
{
    public function run(): void
    {
        // DATA MATA PELAJARAN
        $mataPelajaran = [
            [
                'kode_mapel' => 'PWEB',
                'nama_mapel' => 'Pemrograman Web',
            ],
            [
                'kode_mapel' => 'BD',
                'nama_mapel' => 'Basis Data',
            ],
            [
                'kode_mapel' => 'PBO',
                'nama_mapel' => 'Pemrograman Berorientasi Objek',
            ],
            [
                'kode_mapel' => 'PKK',
                'nama_mapel' => 'Projek Kreatif dan Kewirausahaan',
            ],
            [
                'kode_mapel' => 'INF',
                'nama_mapel' => 'Informatika',
            ],
        ];

        foreach ($mataPelajaran as $mapel) {
            MataPelajaran::updateOrCreate(
                [
                    'kode_mapel' => $mapel['kode_mapel'],
                ],
                [
                    'nama_mapel' => $mapel['nama_mapel'],
                ]
            );
        }


        // DATA JADWAL MENGAJAR
        $jadwal = [
            [
                'kode_mapel' => 'PWEB',
                'kelas_id' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '09:00:00',
            ],
            [
                'kode_mapel' => 'BD',
                'kelas_id' => 1,
                'hari' => 'Selasa',
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '11:00:00',
            ],
            [
                'kode_mapel' => 'PBO',
                'kelas_id' => 2,
                'hari' => 'Rabu',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '09:00:00',
            ],
            [
                'kode_mapel' => 'PKK',
                'kelas_id' => 2,
                'hari' => 'Kamis',
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '11:00:00',
            ],
            [
                'kode_mapel' => 'INF',
                'kelas_id' => 1,
                'hari' => 'Jumat',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '09:00:00',
            ],
        ];

        foreach ($jadwal as $item) {

            $mapel = MataPelajaran::where(
                'kode_mapel',
                $item['kode_mapel']
            )->first();

            JadwalMengajar::updateOrCreate(
                [
                    'guru_id' => 9,
                    'mata_pelajaran_id' => $mapel->id,
                    'kelas_id' => $item['kelas_id'],
                    'hari' => $item['hari'],
                ],
                [
                    'jam_mulai' => $item['jam_mulai'],
                    'jam_selesai' => $item['jam_selesai'],
                ]
            );
        }
    }
}
