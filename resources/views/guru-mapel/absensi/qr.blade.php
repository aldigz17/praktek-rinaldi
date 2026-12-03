
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QR Absensi Mapel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .logo img {
            width: 65px;
            height: 65px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .school-name {
            color: #172554;
            font-size: 17px;
            margin-bottom: 25px;
        }

        h2 {
            color: #172554;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .info {
            background: #eff6ff;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            text-align: left;
        }

        .info p {
            margin-bottom: 10px;
            color: #334155;
            font-size: 14px;
        }

        .info p:last-child {
            margin-bottom: 0;
        }

        .qr-box {
            padding: 20px;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            display: inline-block;
            margin-bottom: 20px;
            background: white;
        }

        .qr-box img {
            width: 280px;
            max-width: 100%;
        }

        .instruction {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-download {
            background: #16a34a;
        }

        .btn-download:hover {
            background: #15803d;
        }

        .btn-kembali {
            background: #2563eb;
        }

        .btn-kembali:hover {
            background: #1d4ed8;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="logo">
            <img
                src="{{ asset('images/logo-teratai.webp') }}"
                alt="Logo Sekolah"
            >
        </div>

        <h3 class="school-name">
            SMK TERATAI PUTIH GLOBAL 4
        </h3>

        <h2>QR Code Absensi Mata Pelajaran</h2>

        <p class="description">
            Silakan minta siswa melakukan scan QR Code untuk mengisi absensi.
        </p>

        <div class="info">

            <p>
                <strong>Mata Pelajaran:</strong>
                {{ $sesi->mataPelajaran->nama_mapel ?? '-' }}
            </p>

            <p>
                <strong>Kelas:</strong>
                {{ $sesi->kelas->nama_kelas ?? '-' }}
            </p>

            <p>
                <strong>Mulai:</strong>
                {{ $sesi->mulai_at->format('d-m-Y H:i') }}
            </p>

            <p>
                <strong>Selesai:</strong>
                {{ $sesi->selesai_at->format('d-m-Y H:i') }}
            </p>

        </div>

        <div class="qr-box">

            <img
                id="qrImage"
                src="{{ $qrCode }}"
                alt="QR Code Absensi"
            >

        </div>

        <p class="instruction">
            Arahkan kamera HP siswa ke QR Code di atas.
        </p>

        <div class="buttons">

            <button
                type="button"
                onclick="downloadQR()"
                class="btn btn-download"
            >
                Download QR Code PNG
            </button>

            <a
                href="{{ route('guru-mapel.absensi.index') }}"
                class="btn btn-kembali"
            >
                Kembali ke Absensi
            </a>

        </div>

    </div>


    <script>
        function downloadQR() {
            const image = document.getElementById('qrImage');

            if (!image.complete || image.naturalWidth === 0) {
                alert('QR Code belum selesai dimuat.');
                return;
            }

            const canvas = document.createElement('canvas');

            const ukuran = 1000;

            canvas.width = ukuran;
            canvas.height = ukuran;

            const context = canvas.getContext('2d');

            context.fillStyle = '#ffffff';
            context.fillRect(0, 0, ukuran, ukuran);

            context.drawImage(
                image,
                0,
                0,
                ukuran,
                ukuran
            );

            canvas.toBlob(function(blob) {
                if (!blob) {
                    alert('Gagal membuat file PNG.');
                    return;
                }

                const url = URL.createObjectURL(blob);

                const link = document.createElement('a');

                link.href = url;
                link.download = 'QR-Absensi-{{ $sesi->id }}.png';

                document.body.appendChild(link);

                link.click();

                document.body.removeChild(link);

                URL.revokeObjectURL(url);

            }, 'image/png');
        }
    </script>

</body>

</html>
