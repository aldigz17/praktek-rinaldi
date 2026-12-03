<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Jadwal Absensi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000010;
        }

        h1 {
            margin-bottom: 10px;
            color: #1e293b;
        }

        p {
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .info {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error {
            color: #dc2626;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('admin.absensi.index') }}" class="back">
        ← Kembali
    </a>

    <div class="card">
        <h1>Buat Jadwal Absensi</h1>
        <p>Atur jadwal absensi untuk seluruh kelas.</p>

        <div class="info">
            QR Code akan dibuat otomatis dan berbeda untuk setiap kelas.
            Semua kelas menggunakan jadwal yang sama.
        </div>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.absensi.store') }}" method="POST">
            @csrf

            <label>Waktu Mulai</label>
            <input type="datetime-local"
                   name="mulai_at"
                   value="{{ old('mulai_at') }}"
                   required>

            <label>Waktu Selesai</label>
            <input type="datetime-local"
                   name="selesai_at"
                   value="{{ old('selesai_at') }}"
                   required>

            <button type="submit">Buat Jadwal Semua Kelas</button>
        </form>
    </div>

</div>
</body>
</html>