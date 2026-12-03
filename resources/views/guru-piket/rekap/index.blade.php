<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi - Guru Piket</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #333;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            padding: 25px 20px;
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo img {
            width: 65px;
            height: 65px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .logo h2 {
            font-size: 18px;
        }

        .logo p {
            font-size: 12px;
            margin-top: 5px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #2563eb;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #172554;
            margin-bottom: 8px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .card h3 {
            color: #172554;
            margin-bottom: 10px;
        }

        .filter {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-weight: bold;
            font-size: 14px;
        }

        input, select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 7px;
            min-width: 180px;
        }

        button {
            background: #172554;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        button:hover {
            background: #2563eb;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #172554;
            color: white;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .hadir {
            background: #d1fae5;
            color: #047857;
        }

        .terlambat {
            background: #fef3c7;
            color: #92400e;
        }

        .izin, .sakit {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .alpa, .belum {
            background: #fee2e2;
            color: #b91c1c;
        }

        .success {
            background: #d1fae5;
            color: #047857;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .filter {
                flex-direction: column;
                align-items: stretch;
            }

            input, select {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="logo">
            <img src="{{ asset('images/logo-teratai.webp') }}" alt="Logo Sekolah">

            <h2>ABSENSI SEKOLAH</h2>

            <p>SMK Teratai Putih Global 4</p>
        </div>

        <a href="{{ route('guru-piket.dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('guru-piket.absensi.index') }}">
            QR Absensi Masuk
        </a>

        <a href="{{ route('guru-piket.monitoring') }}">
            Monitoring Absensi
        </a>

        <a href="{{ route('guru-piket.rekap') }}" class="active">
            Rekap Absensi
        </a>

    </aside>

    <main class="main">

        <div class="header">
            <h1>Rekap Absensi</h1>
            <p>Riwayat kehadiran siswa berdasarkan kelas dan tanggal.</p>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <section class="card">
            <h3 style="margin-bottom: 20px;">Filter Rekap</h3>

            <form action="{{ route('guru-piket.rekap') }}" method="GET" class="filter">

                <div class="form-group">
                    <label>Tanggal</label>
                    <input
                        type="date"
                        name="tanggal"
                        value="{{ $tanggal }}"
                    >
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas_id">
                        @foreach($kelas as $item)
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
                    <label>Sesi Absensi</label>
                    <select name="sesi_id">
                        @forelse($daftarSesi as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ $sesiId == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->mulai_at->format('H:i') }}
                                -
                                {{ $item->selesai_at->format('H:i') }}
                            </option>
                        @empty
                            <option value="">Tidak ada sesi selesai</option>
                        @endforelse
                    </select>
                </div>

                <button type="submit">Tampilkan</button>

            </form>
        </section>

        <section class="card">

            <h3>Data Kehadiran Siswa</h3>

            @if($sesiTerpilih)

                <p style="margin-top: 10px;">
                    Kelas:
                    <strong>{{ $sesiTerpilih->kelas->nama_kelas ?? '-' }}</strong>
                    |
                    Waktu:
                    <strong>
                        {{ $sesiTerpilih->mulai_at->format('H:i') }}
                        -
                        {{ $sesiTerpilih->selesai_at->format('H:i') }}
                    </strong>
                </p>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Status</th>
                                <th>Waktu Absen</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($siswa as $index => $item)
                                @php
                                    $dataAbsen = $item->absensi->first();
                                    $status = $dataAbsen->status ?? 'belum';
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nis }}</td>
                                    <td>{{ $item->user->name ?? '-' }}</td>

                                    <td>
                                        <span class="badge {{ $status }}">
                                            {{ ucfirst($status === 'belum' ? 'Belum Absen' : $status) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $dataAbsen && $dataAbsen->waktu_absen
                                            ? $dataAbsen->waktu_absen->format('H:i:s')
                                            : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty">
                                        Belum ada data siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            @else
                <div class="empty">
                    Belum ada sesi absensi yang selesai pada tanggal ini.
                </div>
            @endif

        </section>

    </main>

</body>
</html>