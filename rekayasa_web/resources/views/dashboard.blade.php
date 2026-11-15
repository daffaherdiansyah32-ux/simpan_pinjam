<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Simpan Pinjam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary p-3">
    <span class="navbar-brand">Aplikasi Simpan Pinjam</span>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-light">Logout</button>
    </form>
</nav>

<div class="container mt-4">
    <h3>Selamat Datang, {{ auth()->user()->name }}</h3>
    <p>Dashboard Pengelolaan Simpan Pinjam</p>

    <div class="row g-3 mt-3">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Data Anggota</h5>
                <a href="{{ route('anggota.index') }}" class="btn btn-primary">Kelola Anggota</a>
                <a href="{{ route('laporan.anggota') }}" class="btn btn-outline-danger mt-2">Cetak PDF</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Data Simpanan</h5>
                <a href="{{ route('simpanan.index') }}" class="btn btn-success">Kelola Simpanan</a>
                <a href="{{ route('laporan.simpanan') }}" class="btn btn-outline-danger mt-2">Cetak PDF</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Data Pinjaman</h5>
                <a href="{{ route('pinjaman.index') }}" class="btn btn-warning">Kelola Pinjaman</a>
                <a href="{{ route('laporan.pinjaman') }}" class="btn btn-outline-danger mt-2">Cetak PDF</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>