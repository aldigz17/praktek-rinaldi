<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi | Absensi Sekolah</title>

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
            background: #172554;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #334477;
        }

        .brand img {
            width: 85px;
            height: 85px;
            object-fit: contain;
        }

        .brand h3 { margin-top: 10px; }
        .brand p { color: #bfdbfe; font-size: 11px; margin-top: 5px; }

        .menu { margin-top: 30px; }

        .menu a {
            display: block;
            padding: 14px;
            margin-bottom: 9px;
            color: #dbeafe;
            text-decoration: none;
            border-radius: 9px;
        }

        .menu a:hover,
        .menu a.active {
            background: #2563eb;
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
        }

        .topbar h1 { color: #172554; }
        .topbar p { color: #64748b; margin-top: 5px; }

        .logout button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-weight: 600;
            color: #334155;
        }

        input, select {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            min-width: 180px;
        }

        .btn {
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .hadir { background: #dcfce7; color: #166534; }
        .terlambat { background: #fef3c7; color: #92400e; }
        .izin { background: #dbeafe; color: #1e40af; }
        .sakit { background: #f3e8ff; color: #7e22ce; }
        .alpa { background: #fee2e2; color: #b91c1c; }
        .belum { background: #e2e8f0; color: #475569; }

        .photo-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        .info {
            color: #64748b;
            margin-bottom: 18px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 130px;
        }

        .status-form select {
            width: 100%;
            min-width: 130px;
            padding: 9px;
        }

        .btn-save {
            background: #2563eb;
            color: white;
            border: none;
            padding: 9px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-save:hover {
            background: #1d4ed8;
        }

        @media(max-width: 800px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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
        <a href="/admin/dashboard">🏠 Home</a>
        <a href="{{ route('admin.siswa.index') }}">👨‍🎓 Data Siswa</a>
        <a href="{{ route('admin.kelas.index') }}">🏫 Data Kelas</a>
        <a href="{{ route('admin.absensi.index') }}">📷 Sesi Absensi</a>
        <a href="{{ route('admin.absensi.rekap') }}" class="active">📊 Laporan Absensi</a>
    </nav>
</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Rekap Absensi</h1>
            <p>Laporan kehadiran siswa SMK Teratai Putih Global 4</p>
        </div>

        <form action="/logout" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </header>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- FILTER LAPORAN --}}
    <section class="content">

        <h2 style="margin-bottom: 20px; color: #1e3a8a;">
            Filter Laporan
        </h2>

        <form action="{{ route('admin.absensi.rekap') }}" method="GET" class="filters">

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}">
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <select name="kelas_id">
                    @foreach($kelas as $item)
                        <option value="{{ $item->id }}"
                            {{ $kelasId == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Sesi Absensi</label>
                <select name="sesi_id">
                    @foreach($daftarSesi as $item)
                        <option value="{{ $item->id }}"
                            {{ $sesiId == $item->id ? 'selected' : '' }}>
                            {{ $item->mulai_at->format('H:i') }}
                            - {{ $item->selesai_at->format('H:i') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn">
                Tampilkan
            </button>

        </form>
    </section>

    {{-- TABEL REKAP --}}
    <section class="content">

        <h2 style="color: #1e3a8a; margin-bottom: 10px;">
            Daftar Kehadiran Siswa
        </h2>

        <p class="info">
            @if($sesiTerpilih)
                Kelas: {{ $sesiTerpilih->kelas->nama_kelas }}
                | Tanggal: {{ $tanggal }}
            @else
                Belum ada sesi absensi untuk filter yang dipilih.
            @endif
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Status</th>
                        <th>Waktu Absen</th>
                        <th>Foto Bukti</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($siswa as $item)

                        @php
                            $absen = $item->absensi->first();
                            $status = $absen->status ?? 'belum';
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->user->name ?? '-' }}</td>

                            <td>{{ $item->nis }}</td>

                            <td>
                                <span class="badge {{ $status }}">
                                    {{ ucfirst($status == 'belum' ? 'Belum Absen' : $status) }}
                                </span>
                            </td>

                            <td>
                                {{ $absen?->waktu_absen?->format('H:i:s') ?? '-' }}
                            </td>

                            <td>
                                @if($absen && $absen->foto_path)
                                    <a class="photo-link"
                                       href="{{ asset('storage/'.$absen->foto_path) }}"
                                       target="_blank">
                                        Lihat Foto
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- FORM UBAH STATUS --}}
                            <td>
                                @if($sesiTerpilih)

                                    <form class="status-form"
                                          action="{{ route('admin.absensi.updateStatus', $item->id) }}"
                                          method="POST">

                                        @csrf

                                        <input type="hidden"
                                               name="sesi_id"
                                               value="{{ $sesiTerpilih->id }}">

                                        <select name="status" required>
                                            <option value="hadir"
                                                {{ $status == 'hadir' ? 'selected' : '' }}>
                                                Hadir
                                            </option>

                                            <option value="terlambat"
                                                {{ $status == 'terlambat' ? 'selected' : '' }}>
                                                Terlambat
                                            </option>

                                            <option value="izin"
                                                {{ $status == 'izin' ? 'selected' : '' }}>
                                                Izin
                                            </option>

                                            <option value="sakit"
                                                {{ $status == 'sakit' ? 'selected' : '' }}>
                                                Sakit
                                            </option>

                                            <option value="alpa"
                                                {{ $status == 'alpa' ? 'selected' : '' }}>
                                                Alpa
                                            </option>
                                        </select>

                                        <button type="submit" class="btn-save">
                                            Simpan
                                        </button>

                                    </form>

                                @else
                                    -
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada data siswa atau sesi absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>