<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rekap Absensi Guru Mapel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 333px;
            height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 27px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            text-align: center;
            margin-bottom: 45px;
        }

        .brand img {
            width: 82px;
            height: 90px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .brand h3 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .brand p {
            font-size: 16px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 18px;
            margin-bottom: 10px;
            border-radius: 10px;
            font-size: 18px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #2563eb;
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: 333px;
            width: calc(100% - 333px);
            min-height: 100vh;
        }

        .topbar {
            height: 100px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 45px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .logout {
            background: #dc2626;
            color: white;
            padding: 13px 23px;
            border-radius: 9px;
            font-size: 16px;
            border: none;
            cursor: pointer;
        }

        .content {
            padding: 40px 45px;
            width: 100%;
        }

        .content h2 {
            color: #172554;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: 18px;
            margin-bottom: 30px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            width: 100%;
        }

        /* FILTER */
        .filter {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #334155;
            font-size: 16px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            font-size: 16px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2563eb;
        }

        .btn-filter {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 9px;
            cursor: pointer;
            margin-top: 25px;
            font-size: 16px;
        }

        .btn-filter:hover {
            background: #1d4ed8;
        }

        /* RINGKASAN */
        .summary {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-box {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            min-width: 0;
        }

        .summary-box p {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .summary-box h3 {
            color: #172554;
            font-size: 30px;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th,
        td {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 16px;
        }

        th {
            background: #eff6ff;
            color: #172554;
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .hadir {
            background: #dcfce7;
            color: #166534;
        }

        .terlambat {
            background: #fef3c7;
            color: #92400e;
        }

        .izin {
            background: #dbeafe;
            color: #1e40af;
        }

        .sakit {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .alpa {
            background: #fee2e2;
            color: #991b1b;
        }

        .kosong {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .summary {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .content {
                padding: 30px;
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 230px;
                padding: 25px 18px;
            }

            .brand h3 {
                font-size: 18px;
            }

            .menu a {
                font-size: 15px;
                padding: 14px;
            }

            .main {
                margin-left: 230px;
                width: calc(100% - 230px);
            }

            .filter {
                grid-template-columns: 1fr;
            }

            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                width: 170px;
                padding: 20px 10px;
            }

            .brand img {
                width: 65px;
                height: 70px;
            }

            .brand h3 {
                font-size: 13px;
            }

            .brand p {
                font-size: 11px;
            }

            .main {
                margin-left: 170px;
                width: calc(100% - 170px);
            }

            .menu a {
                font-size: 12px;
                padding: 11px 8px;
            }

            .summary {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .summary-box {
                padding: 15px;
            }

            .summary-box h3 {
                font-size: 22px;
            }

            .card {
                padding: 15px;
            }

            .topbar {
                height: 75px;
                padding: 0 15px;
            }

            .content {
                padding: 15px;
            }

            .content h2 {
                font-size: 21px;
            }

            .subtitle {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">

            <img
                src="{{ asset('images/logo-teratai.webp') }}"
                alt="Logo Sekolah"
            >

            <h3>ABSENSI SEKOLAH</h3>

            <p>SMK Teratai Putih Global 4</p>

        </div>

        <nav class="menu">

            <a href="{{ route('guru-mapel.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('guru-mapel.jadwal') }}">
                Jadwal Mengajar
            </a>

            <a href="{{ route('guru-mapel.absensi.index') }}">
                Sesi Absensi Mapel
            </a>

            <a href="{{ route('guru-mapel.rekap') }}" class="active">
                Rekap Absensi
            </a>

        </nav>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="topbar">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout">
                    Logout
                </button>
            </form>

        </div>


        <div class="content">

            <h2>Rekap Absensi Mata Pelajaran</h2>

            <p class="subtitle">
                Lihat laporan kehadiran siswa berdasarkan mata pelajaran.
            </p>


            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif


            <!-- FILTER REKAP -->
            <div class="card">

                <form
                    action="{{ route('guru-mapel.rekap') }}"
                    method="GET"
                >

                    <div class="filter">

                        <div class="form-group">
                            <label>Tanggal</label>

                            <input
                                type="date"
                                name="tanggal"
                                value="{{ $tanggal }}"
                                required
                            >
                        </div>


                        <div class="form-group">
                            <label>Kelas</label>

                            <select name="kelas_id">

                                <option value="">
                                    Semua Kelas
                                </option>

                                @foreach ($kelas as $item)
                                    <option
                                        value="{{ $item->id }}"
                                        {{ $kelasId == $item->id ? 'selected' : '' }}
                                    >
                                        {{ $item->nama_kelas }}
                                    </option>
                                @endforeach

                            </select>
                        </div>


                        <div class="form-group">
                            <label>Mata Pelajaran</label>

                            <select name="mata_pelajaran_id">

                                <option value="">
                                    Semua Mata Pelajaran
                                </option>

                                @foreach ($mataPelajaran as $item)
                                    <option
                                        value="{{ $item->id }}"
                                        {{ $mapelId == $item->id ? 'selected' : '' }}
                                    >
                                        {{ $item->nama_mapel }}
                                    </option>
                                @endforeach

                            </select>
                        </div>


                        <div class="form-group">
                            <label>Sesi Absensi</label>

                            <select name="sesi_id">

                                <option value="">
                                    Pilih Sesi Absensi
                                </option>

                                @foreach ($daftarSesi as $item)
                                    <option
                                        value="{{ $item->id }}"
                                        {{ $sesiId == $item->id ? 'selected' : '' }}
                                    >
                                        {{ $item->mataPelajaran->nama_mapel ?? '-' }}
                                        -
                                        {{ $item->kelas->nama_kelas ?? '-' }}
                                        -
                                        {{ $item->mulai_at->format('H:i') }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                    </div>


                    <button type="submit" class="btn-filter">
                        Tampilkan Rekap
                    </button>

                </form>

            </div>


            <!-- HASIL REKAP -->
            @if ($sesiTerpilih)

                @php
                    $jumlahHadir = $siswa->filter(function ($item) {
                        return optional($item->absensi->first())->status == 'hadir';
                    })->count();

                    $jumlahTerlambat = $siswa->filter(function ($item) {
                        return optional($item->absensi->first())->status == 'terlambat';
                    })->count();

                    $jumlahIzin = $siswa->filter(function ($item) {
                        return optional($item->absensi->first())->status == 'izin';
                    })->count();

                    $jumlahSakit = $siswa->filter(function ($item) {
                        return optional($item->absensi->first())->status == 'sakit';
                    })->count();

                    $jumlahAlpa = $siswa->filter(function ($item) {
                        $status = optional($item->absensi->first())->status;

                        return !$status || $status == 'alpa';
                    })->count();
                @endphp


                <!-- RINGKASAN -->
                <div class="summary">

                    <div class="summary-box">
                        <p>Hadir</p>
                        <h3>{{ $jumlahHadir }}</h3>
                    </div>

                    <div class="summary-box">
                        <p>Terlambat</p>
                        <h3>{{ $jumlahTerlambat }}</h3>
                    </div>

                    <div class="summary-box">
                        <p>Izin</p>
                        <h3>{{ $jumlahIzin }}</h3>
                    </div>

                    <div class="summary-box">
                        <p>Sakit</p>
                        <h3>{{ $jumlahSakit }}</h3>
                    </div>

                    <div class="summary-box">
                        <p>Alpa</p>
                        <h3>{{ $jumlahAlpa }}</h3>
                    </div>

                </div>


                <!-- TABEL KEHADIRAN -->
                <div class="card">

                    <h3 style="color:#172554; margin-bottom:20px;">
                        Daftar Kehadiran Siswa
                    </h3>

                    <p style="color:#64748b; margin-bottom:20px;">
                        {{ $sesiTerpilih->mataPelajaran->nama_mapel ?? '-' }}
                        |
                        {{ $sesiTerpilih->kelas->nama_kelas ?? '-' }}
                        |
                        {{ $sesiTerpilih->mulai_at->format('d-m-Y') }}
                    </p>


                    <div class="table-wrapper">

                        <table>

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Waktu Absensi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>


                            <tbody>

                                @forelse ($siswa as $item)

                                    @php
                                        $absensi = $item->absensi->first();

                                        $status = $absensi->status ?? 'alpa';
                                    @endphp

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $item->user->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $item->nis ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $absensi && $absensi->waktu_absen
                                                ? $absensi->waktu_absen->format('H:i:s')
                                                : '-' }}
                                        </td>

                                        <td>
                                            <span class="badge {{ $status }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="kosong">
                                            Belum ada data siswa.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            @else

                <div class="card kosong">
                    Belum ada sesi absensi pada tanggal dan filter tersebut.
                </div>

            @endif

        </div>

    </main>

</body>
</html>
