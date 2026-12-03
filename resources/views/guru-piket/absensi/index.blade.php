
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Absensi Masuk</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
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

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
        }

        .content {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #172554;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-create {
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-create:hover {
            background: #1d4ed8;
        }

        .logout {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #172554;
        }

        .btn-qr {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 9px 14px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-qr:hover {
            background: #1d4ed8;
        }

        .status {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            background: #dcfce7;
            color: #166534;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="logo">
            <img src="{{ asset('images/logo-teratai.webp') }}" alt="Logo Sekolah">

            <h2>ABSENSI SEKOLAH</h2>

            <p>SMK Teratai Putih Global 4</p>
        </div>

        <a href="{{ route('guru-piket.dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('guru-piket.absensi.index') }}" class="active">
            QR Absensi Masuk
        </a>

        <a href="#">
            Monitoring Absensi
        </a>

        <a href="#">
            Rekap Absensi
        </a>

    </div>

    <div class="content">

        <div class="header">

            <h1>Kelola Absensi Masuk</h1>

            <div class="header-actions">

                <a href="{{ route('guru-piket.absensi.create') }}"
                   class="btn-create">
                    + Buat Absensi
                </a>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout">
                        Logout
                    </button>
                </form>

            </div>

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

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($sesi as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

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
                                <a
                                    href="{{ route('guru-piket.absensi.qr', $item->id) }}"
                                    class="btn-qr"
                                >
                                    Lihat QR
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada absensi aktif.
                                Silakan buat absensi baru.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
