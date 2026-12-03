<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas | Absensi Sekolah</title>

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

        .container {
            max-width: 850px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .header h1 {
            color: #1e3a8a;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        input, select {
            width: 100%;
            padding: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
        }

        input:focus, select:focus {
            border-color: #2563eb;
        }

        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        button, .back {
            flex: 1;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            border: none;
            background: #2563eb;
            color: white;
        }

        button:hover {
            background: #1d4ed8;
        }

        .back {
            background: #e2e8f0;
            color: #334155;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        @media(max-width: 600px) {
            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="card">

            <div class="header">
                <img src="{{ asset('images/logo-teratai.webp') }}" alt="Logo Sekolah">

                <h1>Tambah Kelas</h1>
                <p>SMK Teratai Putih Global 4</p>
            </div>

            <form action="{{ route('admin.kelas.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label>Nama Kelas</label>

                    <input
                        type="text"
                        name="nama_kelas"
                        placeholder="Contoh: XI RPL"
                        value="{{ old('nama_kelas') }}"
                        required
                    >

                    @error('nama_kelas')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jurusan</label>

                    <input
                        type="text"
                        name="jurusan"
                        placeholder="Contoh: RPL"
                        value="{{ old('jurusan') }}"
                        required
                    >

                    @error('jurusan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tingkat</label>

                    <select name="tingkat" required>
                        <option value="">Pilih Tingkat</option>
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>

                    @error('tingkat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="buttons">

                    <a href="{{ route('admin.kelas.index') }}" class="back">
                        Kembali
                    </a>

                    <button type="submit">
                        Simpan Kelas
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>