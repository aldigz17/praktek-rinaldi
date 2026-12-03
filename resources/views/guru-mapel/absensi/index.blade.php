<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Absensi Mata Pelajaran</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            display: flex;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 20px;
            position: fixed;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 35px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .logout {
            background: #dc2626;
            color: white;
            padding: 10px 18px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .logout:hover {
            background: #b91c1c;
        }

        .content {
            padding: 35px;
        }

        .content h2 {
            color: #172554;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .btn-tambah {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #eff6ff;
            color: #172554;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            background: #dcfce7;
            color: #166534;
        }

        .status-selesai {
            background: #e2e8f0;
            color: #475569;
        }

        .btn-qr {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 9px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-qr:hover {
            background: #15803d;
        }

        .aksi-selesai {
            color: #94a3b8;
            font-size: 13px;
        }

        .kosong {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                width: calc(100% - 200px);
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 550px) {
            body {
                display: block;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .content {
                padding: 15px;
            }

            .topbar {
                padding: 0 20px;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h2>Guru Mapel</h2>

        <a href="{{ route('guru-mapel.dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('guru-mapel.jadwal') }}">
            Jadwal Mengajar
        </a>

        <a href="{{ route('guru-mapel.absensi.index') }}" class="active">
            Absensi Mapel
        </a>

        <a href="{{ route('guru-mapel.rekap') }}">
            Rekap Absensi
        </a>

    </div>

    <!-- KONTEN UTAMA -->
    <div class="main">

        <div class="topbar">

            <!-- LOGOUT METODE POST -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout">
                    Logout
                </button>
            </form>

        </div>

        <div class="content">

            <h2>Absensi Mata Pelajaran</h2>

            <p class="subtitle">
                Kelola sesi absensi siswa berdasarkan jadwal mengajar.
            </p>

            <div class="card">

                <a
                    href="{{ route('guru-mapel.absensi.create') }}"
                    class="btn-tambah"
                >
                    + Buat Absensi
                </a>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($sesi as $item)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->mataPelajaran->nama_mapel ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->kelas->nama_kelas ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->mulai_at->format('d-m-Y H:i') }}
                                    </td>

                                    <td>
                                        {{ $item->selesai_at->format('d-m-Y H:i') }}
                                    </td>

                                    <td>

                                        @if ($item->status == 'aktif')

                                            <span class="status">
                                                Aktif
                                            </span>

                                        @else

                                            <span class="status status-selesai">
                                                Selesai
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if ($item->status == 'aktif')

                                            <a
                                                href="{{ route('guru-mapel.absensi.qr', $item->id) }}"
                                                class="btn-qr"
                                            >
                                                📷 Lihat QR Code
                                            </a>

                                        @else

                                            <span class="aksi-selesai">
                                                Sesi selesai
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="kosong">
                                        Belum ada sesi absensi.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
