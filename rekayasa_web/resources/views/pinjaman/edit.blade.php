<!DOCTYPE html>
<html>
<head>
    <title>Edit Pinjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Edit Pinjaman</h3>

    <form action="{{ route('pinjaman.update', $pinjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Anggota</label>
        <select name="anggota_id" class="form-control mb-3" required>
            @foreach($anggotas as $a)
                <option value="{{ $a->id }}" {{ $pinjaman->anggota_id == $a->id ? 'selected' : '' }}>
                    {{ $a->nama }}
                </option>
            @endforeach
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3" value="{{ $pinjaman->tanggal }}" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" class="form-control mb-3" value="{{ $pinjaman->jumlah }}" required>

        <label>Status</label>
        <select name="status" class="form-control mb-3">
            <option value="Belum Lunas" {{ $pinjaman->status == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
            <option value="Lunas" {{ $pinjaman->status == 'Lunas' ? 'selected' : '' }}>Lunas</option>
        </select>

        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control mb-3">{{ $pinjaman->keterangan }}</textarea>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>