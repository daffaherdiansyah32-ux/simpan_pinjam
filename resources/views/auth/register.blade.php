@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<section class="card">
    <h1>Buat akun koperasi</h1>
    <p class="muted">Daftarkan akun untuk mulai mengelola data simpan pinjam.</p>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Nama</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>
        @error('name')<div class="field-error">{{ $message }}</div>@enderror
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
        @error('email')<div class="field-error">{{ $message }}</div>@enderror
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required>
        @error('password')<div class="field-error">{{ $message }}</div>@enderror
        <label for="password_confirmation">Ulangi password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        <button class="btn" style="width:100%;margin-top:20px">Buat akun</button>
    </form>
    <p class="muted" style="margin:20px 0 0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</section>
@endsection
