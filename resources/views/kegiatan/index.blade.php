<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kegiatan Ekstrakurikuler</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Kegiatan Ekstrakurikuler</h2>
            <p class="text-muted">Manajemen data kegiatan sekolah</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('laporan.pdf') }}" class="btn btn-danger">
                Cetak PDF
            </a>

            <a href="{{ route('kegiatan.create') }}" class="btn btn-primary">
                + Tambah Kegiatan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table id="tabelKegiatan" class="table table-striped table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Kegiatan</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Pembina</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($kegiatans as $kegiatan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($kegiatan->gambar)
                                    <img src="{{ asset('storage/'.$kegiatan->gambar) }}"
                                         width="75" height="55"
                                         style="object-fit: cover;">
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $kegiatan->nama_kegiatan }}</td>
                            <td>{{ $kegiatan->hari }}</td>
                            <td>{{ $kegiatan->waktu }}</td>
                            <td>{{ $kegiatan->pembina }}</td>

                            <td>
                                <a href="{{ route('kegiatan.show', $kegiatan->id_kegiatan) }}"
                                   class="btn btn-info btn-sm text-white">Detail</a>

                                <a href="{{ route('kegiatan.edit', $kegiatan->id_kegiatan) }}"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('kegiatan.destroy', $kegiatan->id_kegiatan) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            Kembali ke Dashboard
        </a>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<script>
    new DataTable('#tabelKegiatan');
</script>

</body>
</html>