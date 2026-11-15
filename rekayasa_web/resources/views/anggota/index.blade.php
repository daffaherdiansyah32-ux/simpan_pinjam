<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Data Anggota</h3>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">Tambah Anggota</a>
    <a href="{{ route('laporan.anggota') }}" class="btn btn-danger">Cetak PDF</a>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Anggota</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($anggotas as $a)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $a->nomor_anggota }}</td>
                <td>{{ $a->nama }}</td>
                <td>{{ $a->alamat }}</td>
                <td>{{ $a->telepon }}</td>
                <td>
                    <a href="{{ route('anggota.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('anggota.destroy', $a->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus anggota?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>