<!DOCTYPE html>
<html>
<head>
    <title>Data Pinjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Data Pinjaman</h3>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
    <a href="{{ route('pinjaman.create') }}" class="btn btn-primary">Tambah Pinjaman</a>
    <a href="{{ route('laporan.pinjaman') }}" class="btn btn-danger">Cetak PDF</a>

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
                <th>Status</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($pinjamans as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->anggota->nama }}</td>
                <td>{{ $p->tanggal }}</td>
                <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                <td>{{ $p->status }}</td>
                <td>{{ $p->keterangan }}</td>
                <td>
                    <a href="{{ route('pinjaman.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('pinjaman.destroy', $p->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus pinjaman?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>