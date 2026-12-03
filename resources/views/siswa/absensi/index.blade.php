<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Absensi QR Code</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #30206b, #4937a3);
            color: white;
            padding: 25px 18px;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #6555a5;
        }

        .brand img {
            width: 85px;
            height: 85px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .brand h3 {
            font-size: 16px;
        }

        .brand p {
            font-size: 11px;
            color: #d8d0ff;
            margin-top: 5px;
        }

        .menu {
            margin-top: 30px;
        }

        .menu a {
            display: block;
            padding: 14px 15px;
            margin-bottom: 9px;
            color: #e9e4ff;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: #6550bd;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            margin-bottom: 30px;
        }

        .topbar h1 {
            color: #30206b;
            font-size: 26px;
        }

        .topbar p {
            color: #64748b;
            margin-top: 5px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            text-align: center;
        }

        .card h2 {
            color: #30206b;
            margin-bottom: 15px;
        }

        .qr img {
            width: 250px;
            max-width: 100%;
            margin: 20px auto;
        }

        .info {
            color: #64748b;
            line-height: 1.8;
        }

        .status {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 15px;
        }

        .status-hadir {
            background: #dcfce7;
            color: #166534;
        }

        .status-belum {
            background: #fef3c7;
            color: #92400e;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: #4937a3;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin: 8px 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #30206b;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 15px;
            color: #64748b;
        }

        @media(max-width: 800px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu a {
                margin: 0;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <img src="{{ asset('images/logo-teratai.webp') }}" alt="Logo Sekolah">

            <h3>ABSENSI SEKOLAH</h3>
            <p>SMK Teratai Putih Global 4</p>
        </div>

        <nav class="menu">

            <a href="{{ route('siswa.dashboard') }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('siswa.absensi') }}" class="active">
                📷 Absensi QR Code
            </a>

            <a href="{{ route('siswa.riwayat') }}">
                📋 Riwayat Absensi
            </a>

            <a href="{{ route('siswa.profil') }}">
                👤 Profil Saya
            </a>

        </nav>

    </aside>

    <main class="main">

        <header class="topbar">
            <h1>📷 Absensi QR Code</h1>
            <p>Silakan lakukan absensi sesuai jadwal kelas.</p>
        </header>

        <!-- TOMBOL ABSENSI SELALU TERSEDIA -->
        <section class="card">

            <h2>Mulai Absensi</h2>

            <p class="info">
                Scan QR Code dari guru mata pelajaran atau pilih QR Code dari galeri.
            </p>

            <a href="{{ route('absensi.scanner') }}" class="btn">
                📷 Scan QR Code
            </a>

            <a href="{{ route('absensi.scanner') }}" class="btn">
                🖼️ Buka Galeri
            </a>

        </section>

        <!-- DAFTAR STATUS SESI -->
        @forelse($sesi as $item)

            <section class="card">

                <h2>Informasi Sesi Absensi</h2>

                <div class="info">

                    <strong>
                        {{ $item->kelas->nama_kelas ?? '-' }}
                    </strong>

                    <br>

                    Waktu Mulai:
                    {{ $item->mulai_at->format('d-m-Y H:i') }}

                    <br>

                    Waktu Selesai:
                    {{ $item->selesai_at->format('d-m-Y H:i') }}

                </div>

                @if($item->sudahAbsen)

                    <span class="status status-hadir">
                        ✓ Kamu Sudah Melakukan Absensi
                    </span>

                    <p style="margin-top: 15px;">
                        Absensi kamu sudah berhasil tercatat.
                    </p>

                @else

                    <span class="status status-belum">
                        ⚠ Kamu Belum Melakukan Absensi
                    </span>

                @endif

            </section>

        @empty

            <div class="empty">
                <h3>Belum Ada Sesi Absensi</h3>

                <p style="margin-top: 10px;">
                    Belum ada jadwal absensi aktif saat ini.
                </p>
            </div>

        @endforelse

    </main>

</body>
</html>