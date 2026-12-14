<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kegiatan Ekstrakurikuler</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #dbeafe;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA KEGIATAN EKSTRAKURIKULER</h2>
    <p>Data Kegiatan Ekstrakurikuler Sekolah</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Pembina</th>
            </tr>
        </thead>

        <tbody>
            @forelse($kegiatans as $kegiatan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $kegiatan->nama_kegiatan }}</td>
                <td>{{ $kegiatan->hari }}</td>
                <td>{{ $kegiatan->waktu }}</td>
                <td>{{ $kegiatan->pembina }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada data kegiatan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>