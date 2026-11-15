@extends('layouts.app')

@section('title', 'Ubah Simpanan')

@section('content')
<div class="page-head"><div><h1>Ubah transaksi simpanan</h1><div class="muted">Perbarui rincian setoran.</div></div><a class="btn btn-light" href="{{ route('simpanan.index') }}">Kembali</a></div>
<section class="card form-card">
    <form method="POST" action="{{ route('simpanan.update', $simpanan) }}">
        @csrf @method('PUT')
        @include('simpanan.fields')
        <div class="actions" style="margin-top:22px"><button class="btn">Simpan perubahan</button><a class="btn btn-light" href="{{ route('simpanan.index') }}">Batal</a></div>
    </form>
</section>
@endsection
