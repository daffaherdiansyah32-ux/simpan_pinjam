@extends('layouts.app')

@section('title', 'Ubah Pinjaman')

@section('content')
<div class="page-head"><div><h1>Ubah transaksi pinjaman</h1><div class="muted">Perbarui rincian pinjaman.</div></div><a class="btn btn-light" href="{{ route('pinjaman.index') }}">Kembali</a></div>
<section class="card form-card">
    <form method="POST" action="{{ route('pinjaman.update', $pinjaman) }}">
        @csrf @method('PUT')
        @include('pinjaman.fields')
        <div class="actions" style="margin-top:22px"><button class="btn">Simpan perubahan</button><a class="btn btn-light" href="{{ route('pinjaman.index') }}">Batal</a></div>
    </form>
</section>
@endsection
