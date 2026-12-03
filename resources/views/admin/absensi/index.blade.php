<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesi Absensi</title>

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
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            color: #1e293b;
            margin-bottom: 5px;
        }

        .btn {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-qr {
            background: #16a34a;
            padding: 9px 13px;
            font-size: 13px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000010;
            overflow-x: auto;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f8fafc;
        }

        .status {
            background: #dcfce7;
            color: #166534;
            padding: 6px 12px;
            border-radius: 20px;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Sesi Absensi</h1>
            <p>Kelola jadwal absensi seluruh kelas.</p>
        </div>

        <a href="{{ route('admin.absensi.create') }}" class="btn">
            + Buat Jadwal Absensi
        </a>
    </div>

    <div class="card">

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kelas</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
                    <th>Status</th>
                    <th>QR Code</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sesi as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->kelas->nama_kelas ?? 'Kelas tidak ditemukan' }}
                        </td>

                        <td>
                            {{ $item->mulai_at->format('d-m-Y H:i') }}
                        </td>

                        <td>
                            {{ $item->selesai_at->format('d-m-Y H:i') }}
                        </td>

                        <td>
                            <span class="status">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.absensi.qr', $item->id) }}"
                               class="btn btn-qr">
                                Lihat QR Code
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada sesi absensi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>