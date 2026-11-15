<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Simpan Pinjam') · Koperasi</title>
    <style>
        :root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#172b4d;background:#f4f7fb;font-synthesis:none}
        *{box-sizing:border-box}body{margin:0}a{color:#147d70;text-decoration:none}a:hover{color:#0c5d54}
        .topbar{background:#123d3a;color:#fff}.nav{max-width:1120px;margin:auto;min-height:68px;padding:12px 22px;display:flex;align-items:center;justify-content:space-between;gap:18px}
        .brand{font-weight:750;color:#fff;font-size:18px;white-space:nowrap}.nav-links{display:flex;align-items:center;gap:18px;flex-wrap:wrap}.nav-links a{color:#d8ebe8;font-size:14px}
        .nav-user{display:flex;align-items:center;gap:12px;color:#d8ebe8;font-size:14px}.container{max-width:1120px;padding:30px 22px;margin:auto}
        h1{font-size:28px;margin:0 0 8px}h2{font-size:20px;margin:0 0 14px}.muted{color:#64748b}.page-head{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px}
        .card{background:#fff;border:1px solid #e3eaf1;border-radius:14px;padding:22px;box-shadow:0 5px 20px #173d3a0b}.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px;margin:25px 0}
        .stat-label{font-size:13px;color:#64748b}.stat-value{font-size:26px;font-weight:750;margin-top:8px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:8px;background:#147d70;color:#fff;padding:10px 15px;font:inherit;font-size:14px;font-weight:650;cursor:pointer}
        .btn:hover{background:#0c5d54;color:#fff}.btn-light{background:#e8f3f1;color:#12695f}.btn-danger{background:#b93a4b}.btn-danger:hover{background:#922c3a}.btn-small{padding:7px 10px;font-size:13px}
        .actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.table-wrap{overflow:auto}table{border-collapse:collapse;width:100%;margin-top:14px;font-size:14px}th,td{text-align:left;padding:12px;border-bottom:1px solid #e8edf2;vertical-align:top}th{background:#f7fafb;color:#526174;font-size:12px;text-transform:uppercase;letter-spacing:.04em}
        label{display:block;font-size:14px;font-weight:650;margin:15px 0 7px}input,select,textarea{width:100%;border:1px solid #ced8e2;border-radius:8px;padding:11px 12px;font:inherit;background:#fff}textarea{min-height:100px;resize:vertical}
        .form-card{max-width:700px}.field-error{font-size:13px;color:#b42335;margin-top:5px}.alert{padding:12px 15px;border-radius:9px;margin:0 0 18px}.alert-success{background:#e7f6ed;color:#17663a}.alert-error{background:#fff0f0;color:#9e2734}
        .auth-wrap{max-width:460px;margin:48px auto}.auth-wrap .card{padding:30px}.auth-wrap h1{font-size:25px}.footer{color:#8190a3;font-size:13px;text-align:center;padding:20px}
        @media(max-width:720px){.nav{align-items:flex-start;flex-direction:column}.nav-links{gap:12px}.page-head{align-items:flex-start;flex-direction:column}.container{padding:22px 15px}}
    </style>
</head>
<body>
<header class="topbar">
    <nav class="nav">
        <a class="brand" href="{{ route(auth()->check() ? 'dashboard' : 'login') }}">Koperasi | Simpan Pinjam</a>
        @auth
            <div class="nav-links">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('anggota.index') }}">Anggota</a>
                <a href="{{ route('simpanan.index') }}">Simpanan</a>
                <a href="{{ route('pinjaman.index') }}">Pinjaman</a>
            </div>
            <div class="nav-user">
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-light btn-small">Keluar</button></form>
            </div>
        @endauth
        @guest
            <div class="nav-links"><a href="{{ route('login') }}">Masuk</a><a href="{{ route('register') }}">Daftar</a></div>
        @endguest
    </nav>
</header>
<main class="container @guest auth-wrap @endguest">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
<footer class="footer">Aplikasi Pengelolaan Koperasi Simpan Pinjam</footer>
</body>
</html>
