@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Ringkasan koperasi</h1>
        <div class="muted">Halo, {{ auth()->user()->name }}. Berikut ringkasan data yang Anda kelola.</div>
    </div>
    <a class="btn" href="{{ route('anggota.create') }}">+ Tambah anggota</a>
</div>
<section class="stats">
    <div class="card"><div class="stat-label">Anggota</div><div class="stat-value">{{ $jumlahAnggota }}</div></div>
    <div class="card"><div class="stat-label">Transaksi simpanan</div><div class="stat-value">{{ $jumlahSimpanan }}</div><div class="muted">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</div></div>
    <div class="card"><div class="stat-label">Transaksi pinjaman</div><div class="stat-value">{{ $jumlahPinjaman }}</div><div class="muted">Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</div></div>
</section>
<section class="grid">
    <article class="card"><h2>Data anggota</h2><p class="muted">Kelola profil anggota yang terdaftar pada akun Anda.</p><div class="actions"><a class="btn" href="{{ route('anggota.index') }}">Kelola anggota</a><a class="btn btn-light" href="{{ route('laporan.anggota') }}">Unduh PDF</a></div></article>
    <article class="card"><h2>Simpanan</h2><p class="muted">Catat dan pantau setoran simpanan anggota.</p><div class="actions"><a class="btn" href="{{ route('simpanan.index') }}">Daftar simpanan</a><a class="btn btn-light" href="{{ route('laporan.simpanan') }}">Unduh PDF</a></div></article>
    <article class="card"><h2>Pinjaman</h2><p class="muted">Kelola pengajuan, status, dan riwayat pinjaman.</p><div class="actions"><a class="btn" href="{{ route('pinjaman.index') }}">Daftar pinjaman</a><a class="btn btn-light" href="{{ route('laporan.pinjaman') }}">Unduh PDF</a></div></article>
</section>
@endsection
