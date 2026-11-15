@extends('layouts.app')

@section('title', 'Data Simpanan')

@section('content')
<div class="page-head">
    <div><h1>Transaksi simpanan</h1><div class="muted">Daftar setoran simpanan anggota.</div></div>
    <div class="actions"><a class="btn btn-light" href="{{ route('laporan.simpanan') }}">Unduh PDF</a><a class="btn" href="{{ route('simpanan.create') }}">+ Catat simpanan</a></div>
</div>
<section class="card table-wrap">
    <table>
        <thead><tr><th>No.</th><th>Anggota</th><th>Tanggal</th><th>Jumlah</th><th>Keterangan</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($simpanans as $simpanan)
            <tr>
                <td>{{ $loop->iteration }}</td><td>{{ $simpanan->anggota->nama }}</td><td>{{ $simpanan->tanggal }}</td><td>Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}</td><td>{{ $simpanan->keterangan ?: '—' }}</td>
                <td><div class="actions"><a class="btn btn-light btn-small" href="{{ route('simpanan.edit', $simpanan) }}">Ubah</a>
                    <form method="POST" action="{{ route('simpanan.destroy', $simpanan) }}" onsubmit="return confirm('Hapus transaksi simpanan ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-small">Hapus</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada transaksi simpanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
