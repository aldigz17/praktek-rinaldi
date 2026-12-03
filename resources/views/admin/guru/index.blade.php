
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Guru | Absensi Sekolah</title>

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

        /* SIDEBAR */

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
            transition: 0.3s;
        }

        .menu a.active,
        .menu a:hover {
            background: #2563eb;
            color: white;
        }

        /* KONTEN */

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
            font-size: 26px;
            color: #172554;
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

        /* TABEL */

        .card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .card-header h2 {
            color: #1e3a8a;
            font-size: 20px;
        }

        .btn-tambah {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
            padding: 16px;
            text-align: left;
        }

        td {
            padding: 18px 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .jabatan {
            background: #e0e7ff;
            color: #3730a3;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn-hapus {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media (max-width: 800px) {

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
                margin-top: 20px;
            }

            .menu a {
                margin: 0;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .card-header {
                flex-direction: column;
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

            <a href="{{ url('/admin/dashboard') }}">
                🏠 Home
            </a>

            <a href="{{ route('admin.siswa.index') }}">
                👨‍🎓 Data Siswa
            </a>

            <a href="{{ route('admin.kelas.index') }}">
                🏫 Data Kelas
            </a>

            <a
                href="{{ route('admin.guru.index') }}"
                class="active"
            >
                👨‍🏫 Kelola Akun Guru
            </a>

        </nav>

    </aside>



    <!-- KONTEN UTAMA -->

    <main class="main">


        <!-- HEADER -->

        <header class="topbar">

            <div>

                <h1>Data Guru</h1>

                <p>
                    Kelola data guru SMK Teratai Putih Global 4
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



        <!-- TABEL DATA GURU -->

        <section class="card">

            <div class="card-header">

                <h2>Daftar Guru</h2>

                <a
                    href="{{ route('admin.guru.create') }}"
                    class="btn-tambah"
                >
                    + Tambah Guru
                </a>

            </div>


            @if (session('success'))

                <div class="success">

                    {{ session('success') }}

                </div>

            @endif


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Nama Guru</th>

                            <th>NIP</th>

                            <th>Jabatan</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($guru as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->name }}
                                </td>

                                <td>
                                    {{ $item->nip }}
                                </td>

                                <td>

                                    <span class="jabatan">

                                        {{ $item->role == 'guru_piket'
                                            ? 'Guru Piket'
                                            : 'Guru Mapel' }}

                                    </span>

                                </td>

                                <td>

                                    <form
                                        action="{{ route('admin.guru.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun guru ini?')"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-hapus"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="empty"
                                >
                                    Belum ada data guru.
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
