<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f3ff;
            color: #252044;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #30206b, #4937a3);
            color: white;
            padding: 25px 20px;
        }

        .logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo img {
            width: 75px;
            margin-bottom: 12px;
        }

        .logo h3 {
            font-size: 16px;
        }

        .logo p {
            color: #c8c1f5;
            margin-top: 8px;
        }

        .menu {
            margin-top: 30px;
        }

        .menu a {
            display: block;
            color: #e5e1ff;
            text-decoration: none;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 10px;
            transition: .2s;
        }

        .menu a.active,
        .menu a:hover {
            background: #6554c9;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .header h1 {
            color: #392b82;
        }

        .header p {
            color: #85819d;
            margin-top: 7px;
        }

        .logout {
            background: #5542b5;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .profile {
            background: white;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #e9e5ff;
            box-shadow: 0 4px 15px #34217a08;
        }

        .avatar {
            width: 100px;
            height: 100px;
            background: #eeeaff;
            color: #5140ad;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 45px;
            margin: 0 auto 15px;
        }

        .name {
            text-align: center;
            margin-bottom: 30px;
        }

        .name h2 {
            color: #392b82;
            margin-bottom: 7px;
        }

        .name p {
            color: #8983a8;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .item {
            background: #faf9ff;
            border: 1px solid #e9e5ff;
            padding: 18px;
            border-radius: 10px;
        }

        .item label {
            display: block;
            color: #8983a8;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .item strong {
            color: #392b82;
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .note {
            margin-top: 25px;
            padding: 15px;
            background: #f0edff;
            color: #5140ad;
            border-radius: 9px;
            font-size: 13px;
            line-height: 1.6;
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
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

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

@php
    $passwordTersimpan = $siswa->user->password_display ?? null;

    try {
        $sandi = $passwordTersimpan
            ? \Illuminate\Support\Facades\Crypt::decryptString($passwordTersimpan)
            : 'Tidak tersedia';
    } catch (\Throwable $e) {
        $sandi = 'Tidak tersedia';
    }
@endphp

<div class="sidebar">

    <div class="logo">
        <img src="{{ asset('images/logo-teratai.webp') }}" alt="Logo Sekolah">
        <h3>SMK Teratai Putih Global 4</h3>
        <p>Portal Siswa</p>
    </div>

    <div class="menu">
        <a href="{{ route('siswa.dashboard') }}">🏠 Dashboard</a>

        <a href="{{ route('siswa.dashboard') }}#absensi">
            📷 Absensi QR Code
        </a>

        <a href="{{ route('siswa.riwayat') }}">
            📋 Riwayat Absensi
        </a>

        <a href="{{ route('siswa.profil') }}" class="active">
            👤 Profil Saya
        </a>
    </div>

</div>

<div class="main">

    <div class="header">
        <div>
            <h1>Profil Saya</h1>
            <p>Informasi akun siswa</p>
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </div>

    <div class="profile">

        <div class="avatar">👤</div>

        <div class="name">
            <h2>{{ $siswa->user->name }}</h2>
            <p>Siswa SMK Teratai Putih Global 4</p>
        </div>

        <div class="info">

            <div class="item">
                <label>Nama Lengkap</label>
                <strong>{{ $siswa->user->name }}</strong>
            </div>

            <div class="item">
                <label>Nomor Induk Siswa (NIS)</label>
                <strong>{{ $siswa->nis }}</strong>
            </div>

            <div class="item">
                <label>Kelas</label>
                <strong>{{ $siswa->kelas->nama_kelas ?? '-' }}</strong>
            </div>

            <div class="item">
                <label>Jurusan</label>
                <strong>{{ $siswa->kelas->jurusan ?? '-' }}</strong>
            </div>

            <div class="item">
                <label>Tingkat</label>
                <strong>{{ $siswa->kelas->tingkat ?? '-' }}</strong>
            </div>

            <div class="item">
                <label>Sandi</label>
                <strong>{{ $sandi }}</strong>
            </div>

        </div>

        <div class="note">
            Informasi profil siswa sesuai dengan data yang terdaftar
            pada sistem absensi sekolah.
        </div>

    </div>

</div>

</body>
</html>