@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="page-head"><div><h1>Tambah anggota</h1><div class="muted">Lengkapi identitas anggota baru.</div></div><a class="btn btn-light" href="{{ route('anggota.index') }}">Kembali</a></div>
<section class="card form-card">
    <form method="POST" action="{{ route('anggota.store') }}">
        @csrf
        @include('anggota.fields')
        <div class="actions" style="margin-top:22px"><button class="btn">Simpan anggota</button><a class="btn btn-light" href="{{ route('anggota.index') }}">Batal</a></div>
    </form>
</section>
@endsection
