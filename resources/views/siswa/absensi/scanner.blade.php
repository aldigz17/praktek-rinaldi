<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Scanner QR | Absensi Sekolah</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f4f5fb;
            color: #1e293b;
            padding: 30px 15px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #30206b;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(48, 32, 107, .08);
        }

        .scanner-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .scanner-icon {
            width: 65px;
            height: 65px;
            background: #eee9ff;
            color: #4937a3;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 15px;
        }

        .scanner-title h2 {
            color: #30206b;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .scanner-title p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .camera-area {
            position: relative;
            width: 100%;
            max-width: 450px;
            min-height: 300px;
            margin: auto;
            padding: 12px;
            background: #f8fafc;
            border: 2px dashed #c4b5fd;
            border-radius: 16px;
            overflow: hidden;
        }

        #reader {
            width: 100%;
            min-height: 250px;
            overflow: hidden;
            border: none !important;
        }

        #reader video {
            border-radius: 12px;
            object-fit: cover;
        }

        #reader img {
            max-width: 100%;
        }

        #reader__dashboard_section_csr span {
            color: #64748b;
        }

        .camera-placeholder {
            text-align: center;
            padding: 45px 15px;
            color: #94a3b8;
        }

        .camera-placeholder .icon {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .camera-placeholder h3 {
            color: #4937a3;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .camera-placeholder p {
            font-size: 12px;
            line-height: 1.5;
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 22px;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 15px 12px;
            border: none;
            border-radius: 11px;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: #4937a3;
        }

        .btn-primary:hover {
            background: #30206b;
            transform: translateY(-2px);
        }

        .btn-gallery {
            background: #16a34a;
        }

        .btn-gallery:hover {
            background: #15803d;
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
        }

        #fileQr {
            display: none;
        }

        .message-box {
            margin-top: 20px;
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .message-box.error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .message-box.success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #15803d;
        }

        .instructions {
            margin-top: 25px;
            padding: 18px;
            background: #f8fafc;
            border-radius: 12px;
        }

        .instructions h3 {
            color: #30206b;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .instructions p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.8;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #4937a3;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back:hover {
            color: #30206b;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #94a3b8;
            font-size: 11px;
        }

        @media(max-width: 500px) {
            body {
                padding: 20px 12px;
            }

            .container {
                padding: 20px 15px;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .button-group {
                grid-template-columns: 1fr;
            }

            .camera-area {
                min-height: 260px;
            }
        }
    </style>
</head>

<body>

    <div class="page-header">

        <h1>ABSENSI SEKOLAH</h1>

        <p>SMK Teratai Putih Global 4</p>

    </div>

    <div class="container">

        <div class="scanner-title">

            <div class="scanner-icon">
                📷
            </div>

            <h2>Scanner QR Absensi</h2>

            <p>
                Arahkan kamera ke QR Code yang ditampilkan
                oleh Guru Piket atau Guru Mata Pelajaran.
            </p>

        </div>

        <div class="camera-area">

            <div id="reader">

                <div class="camera-placeholder" id="placeholder">

                    <div class="icon">📸</div>

                    <h3>Kamera Belum Aktif</h3>

                    <p>
                        Tekan tombol Scan Kamera untuk mulai
                        memindai QR Code.
                    </p>

                </div>

            </div>

        </div>

        <div class="button-group">

            <button
                type="button"
                class="btn btn-primary"
                id="btnScan"
                onclick="mulaiKamera()"
            >
                📷 Scan Kamera
            </button>

            <button
                type="button"
                class="btn btn-gallery"
                onclick="document.getElementById('fileQr').click()"
            >
                🖼️ Pilih dari Galeri
            </button>

        </div>

        <input
            type="file"
            id="fileQr"
            accept="image/*"
        >

        <div class="message-box" id="pesan">
            Memuat sistem pemindai QR...
        </div>

        <div class="instructions">

            <h3>📌 Petunjuk Penggunaan</h3>

            <p>
                1. Tekan tombol Scan Kamera atau pilih gambar QR dari galeri.
                <br>
                2. Arahkan kamera ke QR Code guru.
                <br>
                3. Tunggu sampai QR berhasil divalidasi.
                <br>
                4. Ikuti instruksi berikutnya untuk menyelesaikan absensi.
            </p>

        </div>

        <a href="{{ route('siswa.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </div>

    <div class="footer">
        © 2026 SMK Teratai Putih Global 4
    </div>

    <script>
        let scanner = null;
        let kameraAktif = false;
        let sedangMemproses = false;
        let librarySiap = false;

        const pesan = document.getElementById("pesan");
        const fileQr = document.getElementById("fileQr");
        const btnScan = document.getElementById("btnScan");

        function tampilkanPesan(teks, jenis = "") {
            pesan.textContent = teks;
            pesan.className = "message-box";

            if (jenis) {
                pesan.classList.add(jenis);
            }
        }

        function muatLibrary(url) {
            return new Promise((resolve, reject) => {

                const script = document.createElement("script");

                script.src = url;

                script.onload = () => {
                    if (typeof Html5Qrcode !== "undefined") {
                        resolve();
                    } else {
                        reject(new Error("Library QR tidak ditemukan."));
                    }
                };

                script.onerror = () => {
                    reject(new Error("Gagal memuat library QR."));
                };

                document.head.appendChild(script);
            });
        }

        async function inisialisasiScanner() {

            try {

                try {
                    await muatLibrary(
                        "https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"
                    );
                } catch (error) {

                    await muatLibrary(
                        "https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"
                    );

                }

                scanner = new Html5Qrcode("reader");

                librarySiap = true;

                tampilkanPesan(
                    "Scanner siap. Silakan mulai memindai QR Code."
                );

            } catch (error) {

                tampilkanPesan(
                    "Library scanner gagal dimuat. Periksa koneksi internet.",
                    "error"
                );

                btnScan.disabled = true;

            }
        }

        async function validasiQR(qrData) {

            if (sedangMemproses) {
                return;
            }

            sedangMemproses = true;

            tampilkanPesan("Sedang memvalidasi QR Code...");

            try {

                if (kameraAktif) {
                    await scanner.stop();
                    kameraAktif = false;
                }

                const response = await fetch(
                    @json(route('absensi.validasiQr')),
                    {
                        method: "POST",

                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": @json(csrf_token()),
                            "Accept": "application/json"
                        },

                        credentials: "same-origin",

                        body: JSON.stringify({
                            qr_data: qrData
                        })
                    }
                );

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(
                        result.message || "QR Code tidak valid."
                    );
                }

                if (!result.redirect) {
                    throw new Error(
                        "Alamat tujuan absensi tidak ditemukan."
                    );
                }

                tampilkanPesan(
                    "QR berhasil divalidasi! Membuka halaman absensi...",
                    "success"
                );

                window.location.href = result.redirect;

            } catch (error) {

                tampilkanPesan(
                    error.message || "Terjadi kesalahan.",
                    "error"
                );

                sedangMemproses = false;

            }
        }

        async function mulaiKamera() {

            if (!librarySiap || !scanner) {
                tampilkanPesan(
                    "Scanner belum siap. Silakan muat ulang halaman.",
                    "error"
                );
                return;
            }

            if (kameraAktif || sedangMemproses) {
                return;
            }

            try {

                tampilkanPesan("Meminta izin kamera...");

                await scanner.start(
                    {
                        facingMode: "environment"
                    },
                    {
                        fps: 10,
                        qrbox: {
                            width: 250,
                            height: 250
                        },
                        aspectRatio: 1
                    },
                    (decodedText) => {
                        validasiQR(decodedText);
                    },
                    () => {}
                );

                kameraAktif = true;

                tampilkanPesan(
                    "Kamera aktif. Arahkan ke QR Code guru."
                );

            } catch (error) {

                tampilkanPesan(
                    "Kamera gagal dibuka. Pastikan izin kamera sudah diberikan. " +
                    error.message,
                    "error"
                );

            }
        }

        fileQr.addEventListener("change", async function() {

            const file = this.files[0];

            if (!file) {
                return;
            }

            if (!librarySiap || !scanner) {
                tampilkanPesan(
                    "Scanner belum siap.",
                    "error"
                );

                this.value = "";
                return;
            }

            if (sedangMemproses) {
                this.value = "";
                return;
            }

            try {

                if (kameraAktif) {
                    await scanner.stop();
                    kameraAktif = false;
                }

                tampilkanPesan(
                    "Sedang membaca QR Code dari gambar..."
                );

                const hasil = await scanner.scanFile(file, true);

                await validasiQR(hasil);

            } catch (error) {

                tampilkanPesan(
                    "QR tidak ditemukan. Coba gambar yang lebih jelas.",
                    "error"
                );

                sedangMemproses = false;

            }

            this.value = "";

        });

        inisialisasiScanner();

    </script>

</body>
</html>
