
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Absensi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
        }

        .container {
            max-width: 750px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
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

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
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

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Buat Absensi Masuk</h2>

        <p class="subtitle">
            Atur waktu absensi masuk siswa.
        </p>

        @if ($errors->any())
            <div class="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('guru-piket.absensi.store') }}" method="POST">

            @csrf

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
                    href="{{ route('guru-piket.absensi.index') }}"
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

</body>
</html>
