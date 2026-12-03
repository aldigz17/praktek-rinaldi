<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Siswa | Absensi Sekolah</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f4f5fb;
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
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #6550bd;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            color: #30206b;
            font-size: 27px;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            margin-top: 5px;
        }

        .logout button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .welcome {
            background: linear-gradient(120deg, #30206b, #6550bd);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(48, 32, 107, .15);
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #e9e4ff;
            font-size: 14px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .info-card {
            background: white;
            padding: 23px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            border-left: 4px solid #6550bd;
        }

        .info-card p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .info-card h3 {
            color: #30206b;
            font-size: 19px;
            word-break: break-word;
        }

        .attendance {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .section-icon {
            width: 45px;
            height: 45px;
            background: #eee9ff;
            color: #4937a3;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
        }

        .section-heading h2 {
            color: #30206b;
            font-size: 19px;
        }

        .section-heading p {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 4px;
        }

        .status-box {
            padding: 20px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 12px;
        }

        .status-box:last-child {
            margin-bottom: 0;
        }

        .status-box h3 {
            color: #30206b;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-hadir {
            background: #dcfce7;
            color: #166534;
        }

        .status-belum {
            background: #fef3c7;
            color: #92400e;
        }

        .status-detail {
            color: #64748b;
            font-size: 13px;
            margin-top: 12px;
            line-height: 1.7;
        }

        .empty {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            color: #64748b;
            border: 1px dashed #cbd5e1;
        }

        .scan-button,
        .download-button {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 22px;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-weight: bold;
            transition: .2s;
        }

        .scan-button {
            background: #4937a3;
        }

        .scan-button:hover {
            background: #30206b;
            transform: translateY(-2px);
        }

        .download-button {
            background: #16a34a;
        }

        .download-button:hover {
            background: #15803d;
            transform: translateY(-2px);
        }

        .qr-container {
            text-align: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 25px;
            margin-top: 15px;
        }

        .qr-container img {
            width: 250px;
            max-width: 100%;
            height: auto;
            background: white;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .qr-container h3 {
            color: #30206b;
            margin-bottom: 10px;
        }

        .qr-container p {
            color: #64748b;
            font-size: 13px;
            margin-top: 12px;
            line-height: 1.6;
        }

        @media(max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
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

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                gap: 15px;
                align-items: flex-start;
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

            <a href="{{ route('siswa.dashboard') }}" class="active">
                🏠 Dashboard
            </a>

            <a href="{{ route('siswa.absensi') }}">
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

    <!-- KONTEN UTAMA -->
    <main class="main">

        <!-- HEADER -->
        <header class="topbar">

            <div>
                <h1>Dashboard Siswa</h1>

                <p>
                    Selamat datang di sistem absensi sekolah.
                </p>
            </div>

            <form
                action="{{ url('/logout') }}"
                method="POST"
                class="logout"
            >

                @csrf

                <button type="submit">
                    Logout
                </button>

            </form>

        </header>

        <!-- SAMBUTAN -->
        <section class="welcome">

            <h2>
                Halo, {{ $siswa->user->name ?? Auth::user()->name }} 👋
            </h2>

            <p>
                Selamat datang di Dashboard Absensi Siswa.
                Pantau kehadiran sekolah dan mata pelajaran kamu di sini.
            </p>

        </section>

        <!-- INFORMASI SISWA -->
        <section class="cards">

            <div class="info-card">

                <p>Nama Siswa</p>

                <h3>
                    {{ $siswa->user->name ?? '-' }}
                </h3>

            </div>

            <div class="info-card">

                <p>Nomor Induk Siswa</p>

                <h3>
                    {{ $siswa->nis ?? '-' }}
                </h3>

            </div>

            <div class="info-card">

                <p>Kelas</p>

                <h3>
                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                </h3>

            </div>

        </section>

        <!-- ABSENSI MASUK SEKOLAH -->
        <section class="attendance">

            <div class="section-heading">

                <div class="section-icon">
                    🏫
                </div>

                <div>
                    <h2>Absensi Masuk Sekolah</h2>

                    <p>
                        QR Code absensi yang dibuat oleh Guru Piket
                    </p>
                </div>

            </div>

            @if($absensiMasuk)

                <div class="status-box">

                    <h3>Absensi Hari Ini</h3>

                    <span class="status status-hadir">
                        ✓ {{ ucfirst($absensiMasuk->status) }}
                    </span>

                    <div class="status-detail">

                        Tanggal:
                        {{ $absensiMasuk->tanggal->format('d-m-Y') }}

                        <br>

                        Jam Masuk:
                        {{ $absensiMasuk->jam_masuk }}

                    </div>

                </div>

            @elseif($qrMasuk)

                <div class="qr-container">

                    <h3>QR Code Absensi Masuk</h3>

                    <img
                        src="{{ $qrMasuk }}"
                        alt="QR Code Absensi Guru Piket"
                    >

                    <p>
                        QR Code ini berasal dari Guru Piket untuk kelas
                        {{ $siswa->kelas->nama_kelas ?? '-' }}.
                    </p>

                    <p>
                        Silakan scan QR Code menggunakan kamera atau
                        halaman scanner absensi untuk melakukan absensi.
                    </p>

                    <!-- TOMBOL UNDUH QR -->
                    <a
                        href="{{ $qrMasuk }}"
                        download="QR-Absensi-Masuk.png"
                        class="download-button"
                    >
                        ⬇️ Unduh QR Code
                    </a>

                    <br>

                    <!-- TOMBOL SCANNER -->
                    <a
                        href="{{ route('absensi.scanner') }}"
                        class="scan-button"
                    >
                        📷 Buka Scanner QR
                    </a>

                </div>

            @else

                <div class="empty">

                    <h3>QR Code Belum Tersedia</h3>

                    <p style="margin-top: 8px;">
                        QR Code absensi akan muncul di sini setelah
                        Guru Piket membuat sesi absensi untuk kelas kamu
                        dan waktu absensi sudah dimulai.
                    </p>

                </div>

            @endif

        </section>

        <!-- ABSENSI MATA PELAJARAN -->
        <section class="attendance">

            <div class="section-heading">

                <div class="section-icon">
                    📚
                </div>

                <div>
                    <h2>Absensi Mata Pelajaran</h2>

                    <p>
                        Status kehadiran berdasarkan sesi QR guru
                    </p>
                </div>

            </div>

            @forelse($sesi as $item)

                <div class="status-box">

                    <h3>
                        {{ $item->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}
                    </h3>

                    <div class="status-detail">

                        Kelas:
                        {{ $item->kelas->nama_kelas ?? '-' }}

                        <br>

                        Waktu:
                        {{ $item->mulai_at->format('d-m-Y H:i') }}

                    </div>

                    @if($item->sudahAbsen)

                        <span class="status status-hadir">
                            ✓ Hadir
                        </span>

                    @else

                        <span class="status status-belum">
                            ⚠ Belum Absen
                        </span>

                    @endif

                </div>

            @empty

                <div class="empty">

                    <h3>Belum Ada Sesi Mata Pelajaran</h3>

                    <p style="margin-top: 8px;">
                        Belum ada jadwal absensi mata pelajaran yang aktif saat ini.
                    </p>

                </div>

            @endforelse

        </section>

        <!-- FOOTER -->
        <footer style="
            margin-top: 40px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        ">
            © 2026 SMK Teratai Putih Global 4
        </footer>

    </main>

</body>
</html>
