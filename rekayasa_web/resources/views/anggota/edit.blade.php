<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Edit Anggota</h3>

    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nomor Anggota</label>
        <input name="nomor_anggota" class="form-control mb-3" value="{{ $anggota->nomor_anggota }}" required>

        <label>Nama</label>
        <input name="nama" class="form-control mb-3" value="{{ $anggota->nama }}" required>

        <label>Alamat</label>
        <textarea name="alamat" class="form-control mb-3" required>{{ $anggota->alamat }}</textarea>

        <label>Telepon</label>
        <input name="telepon" class="form-control mb-3" value="{{ $anggota->telepon }}" required>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>