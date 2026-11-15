@extend('layouts.main')

@section('title','Home')

@section('content')

<div class="hero">
    <h1> Selamat datang </h1>

    <h2>
        PT Teknologi Nusantara
    </h2>

    <p>
        Daffa
    </p>

    <a href="{{ url('/profile') }}" class="button">
        Lihat profile
    </a>
</div>
