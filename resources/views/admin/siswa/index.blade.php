<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | Absensi Sekolah</title>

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
            margin-bottom: 10px;
        }

        .brand h3 {
            font-size: 16px;
        }

        .brand p {
            font-size: 11px;
            color: #bfdbfe;
            margin-top: 5px;
        }

        .menu {
            margin-top: 30px;
        }

        .menu a {
            display: block;
            padding: 14px 15px;
            margin-bottom: 9px;
            color: #dbeafe;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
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
            gap: 15px;
        }

        .topbar h1 {
            color: #172554;
            font-size: 26px;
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

        .content {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .content-header h2 {
            color: #1e3a8a;
            font-size: 20px;
        }

        .btn-add {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .password {
            color: #166534;
            background: #dcfce7;
            padding: 6px 10px;
            border-radius: 6px;
            display: inline-block;
            font-family: monospace;
        }

        .password-empty {
            color: #64748b;
            font-size: 12px;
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

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .empty {
            text-align: center;
            padding: 25px;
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

            .content-header {
                align-items: flex-start;
                flex-direction: column;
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

            <a href="{{ route('admin.siswa.index') }}" class="active">
                👨‍🎓 Data Siswa
            </a>

            <a href="{{ route('admin.kelas.index') }}">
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
                <h1>Data Siswa</h1>
                <p>Kelola data siswa SMK Teratai Putih Global 4</p>
            </div>

            <form action="/logout" method="POST" class="logout">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </header>

        <section class="content">

            <div class="content-header">
                <h2>Daftar Siswa</h2>

                <a href="{{ route('admin.siswa.create') }}" class="btn-add">
                    + Tambah Siswa
                </a>
            </div>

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

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Password</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($siswa as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->user->name ?? '-' }}
                                </td>

                                <td>{{ $item->nis }}</td>

                                <td>
                                    {{ $item->kelas->nama_kelas ?? '-' }}
                                </td>

                                <td>
                                    @if($item->user && $item->user->password_display)
                                        @php
                                            try {
                                                $passwordAsli = \Illuminate\Support\Facades\Crypt::decryptString($item->user->password_display);
                                            } catch (\Exception $e) {
                                                $passwordAsli = null;
                                            }
                                        @endphp

                                        @if($passwordAsli)
                                            <span class="password">
                                                {{ $passwordAsli }}
                                            </span>
                                        @else
                                            <span class="password-empty">
                                                Tidak tersedia
                                            </span>
                                        @endif
                                    @else
                                        <span class="password-empty">
                                            Belum tersedia
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <form
                                        action="{{ route('admin.siswa.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus siswa ini?')"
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
                                <td colspan="6" class="empty">
                                    Belum ada data siswa.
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