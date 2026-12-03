<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Guru Mapel</title>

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
            line-height: 1.6;
        }

        .logout {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        .logout:hover {
            background: #b91c1c;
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

        <a href="{{ route('guru-mapel.dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="{{ route('guru-mapel.jadwal') }}">
            Jadwal Mengajar
        </a>

        <a href="{{ route('guru-mapel.absensi.index') }}">
            Sesi Absensi Mapel
        </a>

        <a href="{{ route('guru-mapel.rekap') }}">
            Rekap Absensi
        </a>

    </div>

    <div class="content">

        <div class="header">

            <h1>Dashboard Guru Mapel</h1>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout">
                    Logout
                </button>
            </form>

        </div>

        <div class="card">
            <h3>Selamat Datang, Guru Mata Pelajaran!</h3>

            <p>
                Selamat datang di Sistem Aplikasi Absensi Sekolah
                SMK Teratai Putih Global 4.
            </p>
        </div>

        <div class="card">
            <h3>Jadwal Mengajar</h3>

            <p>
                Menu untuk melihat jadwal mengajar,
                kelas, dan mata pelajaran yang diampu.
            </p>
        </div>

        <div class="card">
            <h3>Sesi Absensi Mapel</h3>

            <p>
                Menu untuk mengelola sesi absensi
                berdasarkan jadwal mata pelajaran.
            </p>
        </div>

        <div class="card">
            <h3>Rekap Absensi</h3>

            <p>
                Menu untuk melihat laporan kehadiran
                siswa berdasarkan mata pelajaran.
            </p>
        </div>

    </div>

</body>
</html>