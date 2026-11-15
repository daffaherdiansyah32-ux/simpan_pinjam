@extends('layouts.app')

@section('title', 'Data Pinjaman')

@section('content')
<div class="page-head">
    <div><h1>Transaksi pinjaman</h1><div class="muted">Pantau pinjaman dan status pelunasannya.</div></div>
    <div class="actions"><a class="btn btn-light" href="{{ route('laporan.pinjaman') }}">Unduh PDF</a><a class="btn" href="{{ route('pinjaman.create') }}">+ Catat pinjaman</a></div>
</div>
<section class="card table-wrap">
    <table>
        <thead><tr><th>No.</th><th>Anggota</th><th>Tanggal</th><th>Jumlah</th><th>Status</th><th>Keterangan</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($pinjamans as $pinjaman)
            <tr>
                <td>{{ $loop->iteration }}</td><td>{{ $pinjaman->anggota->nama }}</td><td>{{ $pinjaman->tanggal }}</td><td>Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td><td>{{ $pinjaman->status }}</td><td>{{ $pinjaman->keterangan ?: '—' }}</td>
                <td><div class="actions"><a class="btn btn-light btn-small" href="{{ route('pinjaman.edit', $pinjaman) }}">Ubah</a>
                    <form method="POST" action="{{ route('pinjaman.destroy', $pinjaman) }}" onsubmit="return confirm('Hapus transaksi pinjaman ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-small">Hapus</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">Belum ada transaksi pinjaman.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
