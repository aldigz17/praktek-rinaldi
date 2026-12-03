<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Absensi</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            padding: 30px;
            text-align: center;
        }

        .card {
            background: white;
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #00000010;
        }

        h1 {
            color: #166534;
            margin-bottom: 10px;
        }

        .info {
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .class {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: bold;
            margin: 10px 0;
        }

        .qr {
            margin: 20px auto;
        }

        .qr img {
            width: 300px;
            max-width: 100%;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin: 8px 4px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        @media print {
            .btn {
                display: none;
            }

            body {
                background: white;
            }

            .card {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

<div class="card">

    <h1>QR Code Absensi</h1>

    <div class="info">
        <strong>SMK Teratai Putih Global 4</strong><br>

        <span class="class">
            {{ $sesi->kelas->nama_kelas ?? 'Kelas tidak ditemukan' }}
        </span>

        <br>

        Waktu Mulai:
        {{ $sesi->mulai_at->format('d-m-Y H:i') }}

        <br>

        Waktu Selesai:
        {{ $sesi->selesai_at->format('d-m-Y H:i') }}

        <br>

        Status: {{ ucfirst($sesi->status) }}
    </div>

    <div class="qr">
        <img src="{{ $qrCode }}" alt="QR Code Absensi">
    </div>

    <p>QR Code khusus untuk kelas ini.</p>

    <a href="{{ route('admin.absensi.index') }}" class="btn">
        Kembali
    </a>

    <button class="btn" onclick="window.print()">
        Cetak QR Code
    </button>

</div>

</body>
</html>