
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home Admin | Absensi Sekolah</title>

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
            transition: 0.3s;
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

        .welcome {
            background: linear-gradient(120deg, #1d4ed8, #3b82f6);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
            color: #dbeafe;
            line-height: 1.6;
        }

        .section-title {
            margin-bottom: 18px;
            font-size: 19px;
            color: #172554;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-card .icon {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 13px;
        }

        .stat-card h2 {
            font-size: 28px;
            margin-top: 10px;
            color: #1e40af;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .feature-card {
            display: block;
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            transition: 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .feature-card .icon {
            font-size: 30px;
            margin-bottom: 13px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 9px;
            color: #1e3a8a;
        }

        .feature-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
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

            .stats,
            .features {
                grid-template-columns: 1fr;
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

            <a
                href="{{ url('/admin/dashboard') }}"
                class="active"
            >
                🏠 Home
            </a>

            <a href="{{ route('admin.siswa.index') }}">
                👨‍🎓 Data Siswa
            </a>

            <a href="{{ route('admin.kelas.index') }}">
                🏫 Data Kelas
            </a>

            <a href="{{ route('admin.guru.index') }}">
                👨‍🏫 Kelola Akun Guru
            </a>

        </nav>

    </aside>



    <!-- KONTEN UTAMA -->

    <main class="main">


        <!-- HEADER -->

        <header class="topbar">

            <div>

                <h1>Home</h1>

                <p>
                    Halaman utama pengelolaan data sekolah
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
                Selamat Datang, {{ Auth::user()->name }}! 👋
            </h2>

            <p>
                Selamat datang di Sistem Informasi Absensi Sekolah.
                Kelola data siswa, kelas, dan akun guru dengan mudah.
            </p>

        </section>



        <!-- RINGKASAN DATA -->

        <h2 class="section-title">
            Ringkasan Data
        </h2>


        <section class="stats">

            <div class="stat-card">

                <div class="icon">
                    👨‍🎓
                </div>

                <p>Jumlah Siswa</p>

                <h2>
                    {{ $jumlahSiswa }}
                </h2>

            </div>


            <div class="stat-card">

                <div class="icon">
                    🏫
                </div>

                <p>Jumlah Kelas</p>

                <h2>
                    {{ $jumlahKelas }}
                </h2>

            </div>


            <div class="stat-card">

                <div class="icon">
                    👨‍🏫
                </div>

                <p>Jumlah Guru</p>

                <h2>
                    {{ $jumlahGuru }}
                </h2>

            </div>

        </section>



        <!-- MENU PENGELOLAAN -->

        <h2 class="section-title">
            Menu Pengelolaan
        </h2>


        <section class="features">


            <a
                href="{{ route('admin.siswa.index') }}"
                class="feature-card"
            >

                <div class="icon">
                    👨‍🎓
                </div>

                <h3>Data Siswa</h3>

                <p>
                    Mengelola informasi siswa, NIS, dan kelas masing-masing.
                </p>

            </a>



            <a
                href="{{ route('admin.kelas.index') }}"
                class="feature-card"
            >

                <div class="icon">
                    🏫
                </div>

                <h3>Data Kelas</h3>

                <p>
                    Menambah dan mengelola data kelas serta jurusan.
                </p>

            </a>



            <a
                href="{{ route('admin.guru.index') }}"
                class="feature-card"
            >

                <div class="icon">
                    👨‍🏫
                </div>

                <h3>Kelola Akun Guru</h3>

                <p>
                    Mengelola akun Guru Piket dan Guru Mapel.
                </p>

            </a>


        </section>



        <!-- FOOTER -->

        <footer>

            © 2026 SMK Teratai Putih Global 4

        </footer>


    </main>

</body>

</html>
