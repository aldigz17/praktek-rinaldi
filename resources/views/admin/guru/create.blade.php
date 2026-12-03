<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Guru</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #263b80;
            color: white;
            padding: 25px 20px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #4059ad;
        }

        .content {
            flex: 1;
            padding: 35px;
        }

        .content h1 {
            color: #263b80;
            margin-bottom: 25px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 650px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 14px;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-simpan {
            background: #263b80;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        .btn-kembali {
            background: #6c757d;
            color: white;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <h2>ADMIN</h2>

        <a href="{{ url('/admin/dashboard') }}">
            Home
        </a>

        <a href="{{ route('admin.siswa.index') }}">
            Data Siswa
        </a>

        <a href="{{ route('admin.kelas.index') }}">
            Data Kelas
        </a>

        <a href="{{ route('admin.guru.index') }}" class="active">
            Data Guru
        </a>

    </div>


    <div class="content">

        <h1>Tambah Akun Guru</h1>

        <div class="form-container">

            <form action="{{ route('admin.guru.store') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label for="name">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap guru"
                        required
                    >

                    @error('name')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label for="nip">
                        NIP
                    </label>

                    <input
                        type="text"
                        id="nip"
                        name="nip"
                        value="{{ old('nip') }}"
                        placeholder="Masukkan NIP guru"
                        required
                    >

                    @error('nip')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                    @error('password')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label for="role">
                        Jabatan
                    </label>

                    <select id="role" name="role" required>

                        <option value="">
                            -- Pilih Jabatan --
                        </option>

                        <option
                            value="guru_piket"
                            {{ old('role') == 'guru_piket' ? 'selected' : '' }}
                        >
                            Guru Piket
                        </option>

                        <option
                            value="guru_mapel"
                            {{ old('role') == 'guru_mapel' ? 'selected' : '' }}
                        >
                            Guru Mapel
                        </option>

                    </select>

                    @error('role')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="button-group">

                    <button type="submit" class="btn-simpan">
                        Simpan Guru
                    </button>

                    <a
                        href="{{ route('admin.guru.index') }}"
                        class="btn-kembali"
                    >
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>