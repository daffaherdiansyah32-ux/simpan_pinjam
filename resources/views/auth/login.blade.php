@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<section class="card">
    <h1>Selamat datang kembali</h1>
    <p class="muted">Masuk untuk mengelola anggota dan transaksi koperasi.</p>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        @error('email')<div class="field-error">{{ $message }}</div>@enderror
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button class="btn" style="width:100%;margin-top:20px">Masuk</button>
    </form>
    <p class="muted" style="margin:20px 0 0">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
</section>
@endsection
