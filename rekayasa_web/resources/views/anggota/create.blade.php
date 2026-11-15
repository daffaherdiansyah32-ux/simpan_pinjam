<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Tambah Anggota</h3>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf

        <label>Nomor Anggota</label>
        <input name="nomor_anggota" class="form-control mb-3" required>

        <label>Nama</label>
        <input name="nama" class="form-control mb-3" required>

        <label>Alamat</label>
        <textarea name="alamat" class="form-control mb-3" required></textarea>

        <label>Telepon</label>
        <input name="telepon" class="form-control mb-3" required>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>