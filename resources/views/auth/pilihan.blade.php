<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Sekolah</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
        }

        .container {
            width: 90%;
            max-width: 650px;
            padding: 35px;
            background: white;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h1 {
            color: #1e293b;
            margin-bottom: 10px;
        }

        p {
            color: #64748b;
            margin-bottom: 30px;
        }

        .pilihan {
            display: flex;
            gap: 20px;
        }

        .card {
            flex: 1;
            padding: 25px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .card h2 {
            font-size: 20px;
        }

        .card a {
            display: block;
            padding: 12px;
            margin-top: 20px;
            color: white;
            background: #2563eb;
            text-decoration: none;
            border-radius: 7px;
        }

        .card a:hover {
            background: #1d4ed8;
        }

        @media (max-width: 500px) {
            .pilihan {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>ABSENSI SEKOLAH</h1>
        <p>Silakan pilih jenis akun untuk masuk</p>

        <div class="pilihan">

            <div class="card">
                <h2>Guru</h2>
                <p>Masuk sebagai Guru / Admin</p>
                <a href="/login/guru">Login Guru</a>
            </div>

            <div class="card">
                <h2>Siswa</h2>
                <p>Masuk sebagai Siswa</p>
                <a href="/login/siswa">Login Siswa</a>
            </div>

        </div>
    </div>

</body>
</html>