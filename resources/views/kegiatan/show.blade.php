<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow border-0 mx-auto" style="max-width: 650px;">
        <div class="card-header bg-info text-white">
            <h4>Detail Kegiatan</h4>
        </div>

        <div class="card-body">
            @if($kegiatan->gambar)
                <img src="{{ asset('storage/'.$kegiatan->gambar) }}" class="img-fluid rounded mb-3" style="max-height: 300px;">
            @endif

            <h4>{{ $kegiatan->nama_kegiatan }}</h4>
            <p><strong>Hari:</strong> {{ $kegiatan->hari }}</p>
            <p><strong>Waktu:</strong> {{ $kegiatan->waktu }}</p>
            <p><strong>Pembina:</strong> {{ $kegiatan->pembina }}</p>

            <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('kegiatan.edit', $kegiatan->id_kegiatan) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>

</body>
</html>