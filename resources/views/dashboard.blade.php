<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kegiatan Ekstrakurikuler</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fc;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #172554;
            padding: 16px 0;
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .welcome {
            background: linear-gradient(120deg, #1e3a8a, #2563eb);
            color: white;
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 25px;
        }

        .stat-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .content-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .table thead th {
            background: #172554;
            color: white;
            padding: 14px;
        }

        .table td {
            padding: 13px;
        }

        footer {
            color: #64748b;
            text-align: center;
            padding: 25px 0;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-mortarboard-fill me-2"></i>
            Data Kegiatan Ekstrakurikuler
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-4">

    <div class="welcome">
        <h2 class="fw-bold">Dashboard Admin</h2>
        <p class="mb-0">
            Selamat datang di Sistem Informasi Data Kegiatan Ekstrakurikuler.
            Kelola seluruh data kegiatan sekolah dengan mudah.
        </p>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2">Total Kegiatan</p>
                        <h2 class="fw-bold mb-0">{{ $totalKegiatan }}</h2>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2">Jumlah Hari Kegiatan</p>
                        <h2 class="fw-bold mb-0">{{ $totalHari }}</h2>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('kegiatan.index') }}" class="btn btn-primary">
            <i class="bi bi-database me-1"></i>
            Data Kegiatan
        </a>

        <a href="{{ route('laporan.pdf') }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Cetak Laporan PDF
        </a>
    </div>

    <div class="card content-card">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-clock-history me-2 text-primary"></i>
                Kegiatan Terbaru
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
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
                        @forelse($kegiatanTerbaru as $kegiatan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $kegiatan->nama_kegiatan }}</td>
                            <td>{{ $kegiatan->hari }}</td>
                            <td>{{ $kegiatan->waktu }}</td>
                            <td>{{ $kegiatan->pembina }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data kegiatan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <footer>
        &copy; {{ date('Y') }} Sistem Informasi Kegiatan Ekstrakurikuler
        <br>
        <small>Dashboard Administrator</small>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>