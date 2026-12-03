<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Absensi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f3ff;
            color: #252044;
            padding: 20px;
        }

        .container {
            max-width: 550px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 5px 20px #34217a12;
            text-align: center;
        }

        h2 {
            color: #4937a3;
            margin-bottom: 15px;
        }

        .info {
            color: #77718f;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        video, .preview {
            width: 100%;
            border-radius: 12px;
            background: #211b40;
            margin-bottom: 15px;
        }

        .preview {
            display: none;
            background: white;
        }

        button {
            background: #6554c9;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            margin: 5px;
        }

        button:disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        .back {
            display: inline-block;
            margin-top: 18px;
            color: #6554c9;
            text-decoration: none;
        }

        #pesan {
            color: #6554c9;
            margin: 15px 0;
            line-height: 1.5;
        }

        .mapel-box {
            padding: 25px;
            background: #f4f3ff;
            border-radius: 12px;
            margin: 20px 0;
        }

        .mapel-box .icon {
            font-size: 50px;
            margin-bottom: 12px;
        }

        .mapel-box h3 {
            color: #4937a3;
            margin-bottom: 10px;
        }

        .btn-konfirmasi {
            background: #16a34a;
            padding: 15px 25px;
            font-size: 15px;
        }

        .btn-konfirmasi:hover {
            background: #15803d;
        }
    </style>
</head>

<body>

<div class="container">

    @if(is_null($sesi->mata_pelajaran_id))

        {{-- ABSENSI GURU PIKET: MENGGUNAKAN FOTO --}}

        <h2>📸 Verifikasi Absensi Masuk</h2>

        <div class="info">
            <p>Halo, {{ Auth::user()->name }}</p>
            <p>Kelas: {{ $sesi->kelas->nama_kelas ?? '-' }}</p>
            <p>Silakan ambil foto menggunakan kamera.</p>
        </div>

        <video id="kamera" autoplay playsinline muted></video>

        <img id="preview" class="preview" alt="Hasil foto">

        <p id="pesan">Mengaktifkan kamera...</p>

        <button type="button" id="ambilFoto" disabled>
            📷 Ambil Foto
        </button>

        <button type="button" id="ulangiFoto" style="display:none;">
            🔄 Ulangi Foto
        </button>

        <button type="button" id="kirimFoto" style="display:none;">
            ✅ Kirim Absensi
        </button>

    @else

        {{-- ABSENSI GURU MAPEL: TANPA FOTO --}}

        <h2>📚 Absensi Mata Pelajaran</h2>

        <div class="info">
            <p>Halo, {{ Auth::user()->name }}</p>
            <p>Kelas: {{ $sesi->kelas->nama_kelas ?? '-' }}</p>
            <p>Silakan konfirmasi kehadiran kamu.</p>
        </div>

        <div class="mapel-box">
            <div class="icon">✅</div>

            <h3>QR Berhasil Dipindai</h3>

            <p>Identitas dan kelas kamu sudah berhasil diverifikasi.</p>

            <p style="margin-top:10px;">
                Tidak perlu mengambil foto.
            </p>
        </div>

        <p id="pesan">Siap melakukan absensi.</p>

        <button
            type="button"
            id="konfirmasiMapel"
            class="btn-konfirmasi"
        >
            ✅ Konfirmasi Kehadiran
        </button>

    @endif

    <a href="{{ route('siswa.dashboard') }}" class="back">
        ← Kembali ke Dashboard
    </a>

</div>

<script>
    const URL_SIMPAN = @json(route('absensi.simpan'));
    const URL_DASHBOARD = @json(route('siswa.dashboard'));
    const TOKEN = @json($sesi->token);
    const CSRF = @json(csrf_token());

    const pesan = document.getElementById('pesan');

    // Fungsi untuk mengirim data absensi
    async function simpanAbsensi(formData) {

        if (!TOKEN) {
            throw new Error('Token QR tidak ditemukan. Silakan scan ulang.');
        }

        const response = await fetch(URL_SIMPAN, {
            method: 'POST',

            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json'
            },

            body: formData,
            credentials: 'same-origin'
        });

        const responseText = await response.text();

        let result;

        try {
            result = JSON.parse(responseText);
        } catch (error) {
            throw new Error(
                'Respons server tidak valid. Periksa controller absensi.'
            );
        }

        if (!response.ok) {

            let message = result.message || 'Gagal menyimpan absensi.';

            if (message === 'validation.required') {
                message = 'Data wajib belum terkirim. Silakan scan QR ulang.';
            }

            if (result.errors) {
                const firstError = Object.values(result.errors)[0];

                if (firstError && firstError.length > 0) {
                    message = firstError[0];
                }
            }

            throw new Error(message);
        }

        if (result.success === false) {
            throw new Error(result.message || 'Absensi gagal disimpan.');
        }

        pesan.textContent = result.message || 'Absensi berhasil disimpan!';

        window.location.href = URL_DASHBOARD + '?absensi=berhasil';
    }


    @if(is_null($sesi->mata_pelajaran_id))

        // =====================================
        // GURU PIKET: ABSENSI DENGAN FOTO
        // =====================================

        const video = document.getElementById('kamera');
        const preview = document.getElementById('preview');

        const ambilFoto = document.getElementById('ambilFoto');
        const ulangiFoto = document.getElementById('ulangiFoto');
        const kirimFoto = document.getElementById('kirimFoto');

        let stream = null;
        let fotoBlob = null;

        async function bukaKamera() {

            try {

                if (!navigator.mediaDevices ||
                    !navigator.mediaDevices.getUserMedia) {

                    throw new Error(
                        'Browser membutuhkan HTTPS untuk membuka kamera.'
                    );
                }

                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user'
                    },
                    audio: false
                });

                video.srcObject = stream;

                await video.play();

                pesan.textContent = 'Kamera siap! Silakan ambil foto.';
                ambilFoto.disabled = false;

            } catch (error) {

                pesan.textContent = 'Kamera gagal dibuka: ' + error.message;

            }
        }

        ambilFoto.addEventListener('click', function() {

            if (!video.videoWidth || !video.videoHeight) {
                pesan.textContent = 'Kamera belum siap.';
                return;
            }

            const canvas = document.createElement('canvas');

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            canvas.getContext('2d').drawImage(
                video,
                0,
                0,
                canvas.width,
                canvas.height
            );

            canvas.toBlob(function(blob) {

                if (!blob) {
                    pesan.textContent = 'Gagal mengambil foto.';
                    return;
                }

                fotoBlob = blob;

                preview.src = URL.createObjectURL(blob);
                preview.style.display = 'block';
                video.style.display = 'none';

                ambilFoto.style.display = 'none';
                ulangiFoto.style.display = 'inline-block';
                kirimFoto.style.display = 'inline-block';

                pesan.textContent = 'Foto berhasil diambil.';

                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    stream = null;
                }

            }, 'image/jpeg', 0.85);

        });

        ulangiFoto.addEventListener('click', async function() {

            fotoBlob = null;

            preview.style.display = 'none';
            preview.src = '';

            video.style.display = 'block';

            ambilFoto.style.display = 'inline-block';
            ulangiFoto.style.display = 'none';
            kirimFoto.style.display = 'none';

            ambilFoto.disabled = true;

            pesan.textContent = 'Mengaktifkan kamera kembali...';

            await bukaKamera();

        });

        kirimFoto.addEventListener('click', async function() {

            if (!fotoBlob) {
                pesan.textContent = 'Silakan ambil foto terlebih dahulu.';
                return;
            }

            kirimFoto.disabled = true;
            pesan.textContent = 'Sedang menyimpan absensi masuk...';

            const formData = new FormData();

            formData.append('foto', fotoBlob, 'absensi.jpg');
            formData.append('token', TOKEN);

            try {

                await simpanAbsensi(formData);

            } catch (error) {

                pesan.textContent = error.message;
                kirimFoto.disabled = false;

            }

        });

        window.addEventListener('beforeunload', function() {

            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }

        });

        bukaKamera();


    @else

        // =====================================
        // GURU MAPEL: TANPA FOTO
        // =====================================

        const konfirmasiMapel = document.getElementById('konfirmasiMapel');

        konfirmasiMapel.addEventListener('click', async function() {

            konfirmasiMapel.disabled = true;

            pesan.textContent = 'Sedang menyimpan absensi...';

            const formData = new FormData();

            formData.append('token', TOKEN);

            try {

                await simpanAbsensi(formData);

            } catch (error) {

                pesan.textContent = error.message;
                konfirmasiMapel.disabled = false;

            }

        });

    @endif

</script>

</body>
</html>
