
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Absensi Mapel</title>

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
            text-decoration: none;
            font-size: 14px;
        }

        .content {
            padding: 35px;
        }

        .container {
            max-width: 750px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #172554;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #334155;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            cursor: pointer;
        }

        .back {
            background: #64748b;
            color: white;
            padding: 12px 22px;
            border-radius: 7px;
            text-decoration: none;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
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
    </style>
</head>

<body>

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


    <div class="main">

        <div class="topbar">

            <a href="{{ route('logout') }}" class="logout">
                Logout
            </a>

        </div>


        <div class="content">

            <div class="container">

                <h2>Buat Absensi Mata Pelajaran</h2>

                <p class="subtitle">
                    Buat sesi absensi berdasarkan jadwal mengajar.
                </p>


                @if ($errors->any())
                    <div class="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif


                <form
                    action="{{ route('guru-mapel.absensi.store') }}"
                    method="POST"
                >

                    @csrf

                    <div class="form-group">

                        <label>Jadwal Mengajar</label>

                        <select name="jadwal_id" required>

                            <option value="">
                                -- Pilih Jadwal Mengajar --
                            </option>

                            @foreach ($jadwal as $item)

                                <option
                                    value="{{ $item->id }}"
                                    {{ old('jadwal_id') == $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->hari }}
                                    |
                                    {{ $item->mataPelajaran->nama_mapel ?? '-' }}
                                    |
                                    {{ $item->kelas->nama_kelas ?? '-' }}
                                    |
                                    {{ substr($item->jam_mulai, 0, 5) }}
                                    -
                                    {{ substr($item->jam_selesai, 0, 5) }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Tanggal dan Jam Mulai</label>

                        <input
                            type="datetime-local"
                            name="mulai_at"
                            value="{{ old('mulai_at') }}"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Tanggal dan Jam Selesai</label>

                        <input
                            type="datetime-local"
                            name="selesai_at"
                            value="{{ old('selesai_at') }}"
                            required
                        >

                    </div>


                    <div class="buttons">

                        <a
                            href="{{ route('guru-mapel.absensi.index') }}"
                            class="back"
                        >
                            Kembali
                        </a>

                        <button type="submit">
                            Buat Absensi
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>
