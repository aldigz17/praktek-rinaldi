<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi</title>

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

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e9e5ff;
            box-shadow: 0 4px 15px #34217a08;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f4f1ff;
            color: #392b82;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 13px;
            font-weight: bold;
        }

        .foto {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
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
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="logo">
        <img src="{{ asset('images/logo-teratai.webp') }}" alt="Logo Sekolah">
        <h3>SMK Teratai Putih Global 4</h3>
        <p>Portal Siswa</p>
    </div>

    <div class="menu">
        <a href="{{ route('siswa.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('siswa.dashboard') }}#absensi">📷 Absensi QR Code</a>
        <a href="{{ route('siswa.riwayat') }}" class="active">📋 Riwayat Absensi</a>
        <a href="{{ route('siswa.profil') }}">👤 Profil Saya</a>
    </div>

</div>

<div class="main">

    <div class="header">
        <div>
            <h1>Riwayat Absensi</h1>
            <p>Daftar kehadiran kamu</p>
        </div>

        <form action="/logout" method="POST">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </div>

    <div class="card">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Foto</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($riwayat as $item)
                    <tr>
                        <td>{{ $riwayat->firstItem() + $loop->index }}</td>

                        <td>
                            {{ $item->waktu_absen?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $item->waktu_absen?->format('H:i') ?? '-' }}
                        </td>

                        <td>
                            {{ $item->sesi->kelas->nama_kelas ?? '-' }}
                        </td>

                        <td>
                            <span class="status">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        <td>
                            @if ($item->foto_path)
                                <a href="{{ asset('storage/' . $item->foto_path) }}" target="_blank">
                                    <img
                                        src="{{ asset('storage/' . $item->foto_path) }}"
                                        class="foto"
                                        alt="Foto absensi"
                                    >
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada riwayat absensi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $riwayat->links() }}
        </div>

    </div>

</div>

</body>
</html>