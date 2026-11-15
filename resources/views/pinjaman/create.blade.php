@extends('layouts.app')

@section('title', 'Catat Pinjaman')

@section('content')
<div class="page-head"><div><h1>Catat pinjaman</h1><div class="muted">Masukkan pinjaman anggota.</div></div><a class="btn btn-light" href="{{ route('pinjaman.index') }}">Kembali</a></div>
<section class="card form-card">
    @if($anggotas->isEmpty())<div class="alert alert-error">Tambahkan data anggota terlebih dahulu sebelum mencatat transaksi.</div><a class="btn" href="{{ route('anggota.create') }}">Tambah anggota</a>
    @else
    <form method="POST" action="{{ route('pinjaman.store') }}">
        @csrf
        @include('pinjaman.fields')
        <div class="actions" style="margin-top:22px"><button class="btn">Simpan transaksi</button><a class="btn btn-light" href="{{ route('pinjaman.index') }}">Batal</a></div>
    </form>
    @endif
</section>
@endsection
