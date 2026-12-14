<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow border-0 mx-auto" style="max-width: 700px;">
        <div class="card-header bg-warning">
            <h4>Edit Kegiatan</h4>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('kegiatan.update', $kegiatan->id_kegiatan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label><br>
                    @if($kegiatan->gambar)
                        <img src="{{ asset('storage/'.$kegiatan->gambar) }}" width="120" class="mb-2">
                    @else
                        <p>Belum ada gambar</p>
                    @endif
                    <input type="file" name="gambar" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hari</label>
                    <input type="text" name="hari" class="form-control" value="{{ old('hari', $kegiatan->hari) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Waktu</label>
                    <input type="text" name="waktu" class="form-control" value="{{ old('waktu', $kegiatan->waktu) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pembina</label>
                    <input type="text" name="pembina" class="form-control" value="{{ old('pembina', $kegiatan->pembina) }}" required>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>