<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas | Absensi Sekolah</title>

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

        .brand h3 {
            margin-top: 10px;
        }

        .brand p {
            color: #bfdbfe;
            font-size: 11px;
            margin-top: 5px;
        }

        .menu {
            margin-top: 30px;
        }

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

        .topbar h1 {
            color: #172554;
        }

        .topbar p {
            color: #64748b;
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

        .content {
            background: white;
            padding: 25px;
            border-radius: 15px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .content-header h2 {
            color: #1e3a8a;
        }

        .btn-add {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .table-wrapper {
            overflow-x: auto;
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

            .content-header {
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

        <a href="{{ route('admin.siswa.index') }}">
            👨‍🎓 Data Siswa
        </a>

        <a href="{{ route('admin.kelas.index') }}" class="active">
            🏫 Data Kelas
        </a>

        <a href="#">
            👨‍🏫 Kelola Akun Guru
        </a>
    </nav>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Data Kelas</h1>
            <p>Kelola data kelas SMK Teratai Putih Global 4</p>
        </div>

        <form action="/logout" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </header>

    <section class="content">

        <div class="content-header">
            <h2>Daftar Kelas</h2>

            <a href="{{ route('admin.kelas.create') }}" class="btn-add">
                + Tambah Kelas
            </a>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Jurusan</th>
                        <th>Tingkat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kelas as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_kelas }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ $item->tingkat }}</td>

                            <td>
                                <form
                                    action="{{ route('admin.kelas.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kelas ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data kelas.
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