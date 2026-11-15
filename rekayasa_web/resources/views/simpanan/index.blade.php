<!DOCTYPE html>
<html>
<head>
    <title>Data Simpanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Data Simpanan</h3>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
    <a href="{{ route('simpanan.create') }}" class="btn btn-primary">Tambah Simpanan</a>
    <a href="{{ route('laporan.simpanan') }}" class="btn btn-danger">Cetak PDF</a>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($simpanans as $s)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->anggota->nama }}</td>
                <td>{{ $s->tanggal }}</td>
                <td>Rp {{ number_format($s->jumlah, 0, ',', '.') }}</td>
                <td>{{ $s->keterangan }}</td>
                <td>
                    <a href="{{ route('simpanan.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('simpanan.destroy', $s->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus transaksi?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>