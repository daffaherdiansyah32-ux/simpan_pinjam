@extends('layouts.app')

@section('title', 'Ubah Anggota')

@section('content')
<div class="page-head"><div><h1>Ubah anggota</h1><div class="muted">Perbarui data {{ $anggota->nama }}.</div></div><a class="btn btn-light" href="{{ route('anggota.index') }}">Kembali</a></div>
<section class="card form-card">
    <form method="POST" action="{{ route('anggota.update', $anggota) }}">
        @csrf @method('PUT')
        @include('anggota.fields')
        <div class="actions" style="margin-top:22px"><button class="btn">Simpan perubahan</button><a class="btn btn-light" href="{{ route('anggota.index') }}">Batal</a></div>
    </form>
</section>
@endsection
