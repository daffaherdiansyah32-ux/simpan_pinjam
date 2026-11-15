@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
<div class="page-head">
    <div><h1>Data anggota</h1><div class="muted">Kelola identitas anggota koperasi.</div></div>
    <div class="actions"><a class="btn btn-light" href="{{ route('laporan.anggota') }}">Unduh PDF</a><a class="btn" href="{{ route('anggota.create') }}">+ Tambah anggota</a></div>
</div>
<section class="card table-wrap">
    <table>
        <thead><tr><th>No.</th><th>Nomor anggota</th><th>Nama</th><th>Alamat</th><th>Telepon</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($anggotas as $anggota)
            <tr>
                <td>{{ $loop->iteration }}</td><td>{{ $anggota->nomor_anggota }}</td><td>{{ $anggota->nama }}</td><td>{{ $anggota->alamat }}</td><td>{{ $anggota->telepon }}</td>
                <td><div class="actions"><a class="btn btn-light btn-small" href="{{ route('anggota.edit', $anggota) }}">Ubah</a>
                    <form method="POST" action="{{ route('anggota.destroy', $anggota) }}" onsubmit="return confirm('Hapus anggota ini beserta transaksinya?')">@csrf @method('DELETE')<button class="btn btn-danger btn-small">Hapus</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada data anggota. Tambahkan anggota untuk memulai.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
