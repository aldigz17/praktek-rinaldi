<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Guru Piket</title>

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

        .sidebar a.active,
        .sidebar a:hover {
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

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .card h3 {
            color: #172554;
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
        }

        .logout {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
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

        <a href="{{ route('guru-piket.dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="{{ route('guru-piket.absensi.index') }}">
            QR Absensi Masuk
        </a>

        <a href="{{ route('guru-piket.monitoring') }}">
            Monitoring Absensi
        </a>

        <a href="{{ route('guru-piket.rekap') }}">
            Rekap Absensi
        </a>

    </div>

    <div class="content">

        <div class="header">

            <h1>Dashboard Guru Piket</h1>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout">
                    Logout
                </button>
            </form>

        </div>

        <div class="card">
            <h3>Selamat Datang, Guru Piket!</h3>

            <p>
                Selamat datang di Sistem Aplikasi Absensi Sekolah
                SMK Teratai Putih Global 4.
            </p>
        </div>

        <div class="card">
            <h3>QR Absensi Masuk</h3>

            <p>
                Menu untuk mengelola QR Code absensi masuk siswa.
            </p>
        </div>

        <div class="card">
            <h3>Monitoring Absensi</h3>

            <p>
                Menu untuk memantau kehadiran siswa.
            </p>
        </div>

        <div class="card">
            <h3>Rekap Absensi</h3>

            <p>
                Menu untuk melihat laporan kehadiran siswa.
            </p>
        </div>

    </div>

</body>
</html>