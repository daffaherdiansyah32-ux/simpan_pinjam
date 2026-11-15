<!DOCTYPE html>
<html>
<head>
    <title>Edit Simpanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Edit Simpanan</h3>

    <form action="{{ route('simpanan.update', $simpanan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Anggota</label>
        <select name="anggota_id" class="form-control mb-3" required>
            @foreach($anggotas as $a)
                <option value="{{ $a->id }}" {{ $simpanan->anggota_id == $a->id ? 'selected' : '' }}>
                    {{ $a->nama }}
                </option>
            @endforeach
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3" value="{{ $simpanan->tanggal }}" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" class="form-control mb-3" value="{{ $simpanan->jumlah }}" required>

        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control mb-3">{{ $simpanan->keterangan }}</textarea>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('simpanan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>