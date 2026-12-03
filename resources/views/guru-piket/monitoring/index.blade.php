<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Absensi Mapel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f4f6fa;
        }

        .sidebar {
            width: 250px;
            background: #172554;
            color: white;
            padding: 25px 15px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 10px 30px;
        }

        .logo img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .logo h3 {
            font-size: 14px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #2563eb;
        }

        .main {
            flex: 1;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 25px;
        }

        .logout button {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            background: #dc2626;
            color: white;
            cursor: pointer;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h2 {
            color: #172554;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .content-header h3 {
            color: #172554;
        }

        .btn-tambah {
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #eff6ff;
            color: #172554;
        }

        td {
            color: #475569;
        }

        .btn-qr {
            display: inline-block;
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 6px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #dcfce7;
            color: #166534;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 15px;
                overflow-x: auto;
            }

            .content {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="logo">

            <img
                src="{{ asset('images/logo-teratai.webp') }}"
                alt="Logo Sekolah"
            >

            <h3>
                SMK TERATAI PUTIH<br>
                GLOBAL 4
            </h3>

        </div>

        <div class="menu">

            <a href="{{ route('guru-mapel.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('guru-mapel.jadwal') }}">
                Jadwal Mengajar
            </a>

            <a
                href="{{ route('guru-mapel.absensi.index') }}"
                class="active"
            >
                Absensi Mapel
            </a>

            <a href="{{ route('guru-mapel.rekap') }}">
                Rekap Absensi
            </a>

        </div>

    </div>


    <div class="main">

        <div class="topbar">

            <form action="/logout" method="POST">
                @csrf

                <div class="logout">
                    <button type="submit">
                        Logout
                    </button>
                </div>
            </form>

        </div>


        <div class="header">

            <h2>Absensi Mata Pelajaran</h2>

            <p>
                Kelola sesi absensi siswa berdasarkan jadwal mengajar.
            </p>

        </div>


        <div class="content">

            <div class="content-header">

                <h3>Daftar Sesi Absensi</h3>

                <a
                    href="{{ route('guru-mapel.absensi.create') }}"
                    class="btn-tambah"
                >
                    + Buat Absensi
                </a>

            </div>


            @if (session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert error">
                    {{ session('error') }}
                </div>
            @endif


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

                            <td>
                                {{ $loop->iteration }}
                            </td>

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
                                <span class="status">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td>

                                @if (
                                    $item->status === 'aktif' &&
                                    $item->mulai_at->isPast() &&
                                    $item->selesai_at->isFuture()
                                )

                                    <a
                                        href="{{ route('guru-mapel.absensi.qr', $item->id) }}"
                                        class="btn-qr"
                                    >
                                        Lihat QR
                                    </a>

                                @else
                                    -
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada sesi absensi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>
