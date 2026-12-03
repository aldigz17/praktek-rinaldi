
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Jadwal Mengajar</title>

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
            align-items: center;
            margin-bottom: 25px;
        }

        .logout button {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            background: #dc2626;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .logout button:hover {
            background: #b91c1c;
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

        .content h3 {
            color: #172554;
            margin-bottom: 20px;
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
                min-width: 600px;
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

            <a
                href="{{ route('guru-mapel.jadwal') }}"
                class="active"
            >
                Jadwal Mengajar
            </a>

            <a href="{{ route('guru-mapel.absensi.index') }}">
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

            <h2>Jadwal Mengajar</h2>

            <p>
                Berikut adalah daftar jadwal mengajar Anda.
            </p>

        </div>


        <div class="content">

            <h3>Daftar Jadwal Mengajar</h3>

            <table>

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($jadwal as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->hari }}
                            </td>

                            <td>
                                {{ substr($item->jam_mulai, 0, 5) }}
                                -
                                {{ substr($item->jam_selesai, 0, 5) }}
                            </td>

                            <td>
                                {{ $item->mataPelajaran->nama_mapel ?? '-' }}
                            </td>

                            <td>
                                {{ $item->kelas->nama_kelas ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="empty">
                                Belum ada jadwal mengajar.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>