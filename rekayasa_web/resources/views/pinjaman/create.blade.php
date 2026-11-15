<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pinjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Tambah Pinjaman</h3>

    <form action="{{ route('pinjaman.store') }}" method="POST">
        @csrf

        <label>Anggota</label>
        <select name="anggota_id" class="form-control mb-3" required>
            <option value="">Pilih Anggota</option>
            @foreach($anggotas as $a)
                <option value="{{ $a->id }}">{{ $a->nama }}</option>
            @endforeach
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3" required>

        <label>Jumlah Pinjaman</label>
        <input type="number" name="jumlah" class="form-control mb-3" min="1" required>

        <label>Status</label>
        <select name="status" class="form-control mb-3" required>
            <option value="Belum Lunas">Belum Lunas</option>
            <option value="Lunas">Lunas</option>
        </select>

        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control mb-3"></textarea>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>