<!<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            @yield('title')
        </title>

        <link rel="stylesheet" href="{{ asset('css/app.css')}}">
    </head>

    <body>
        {{--  Header / Navigation --}}
        @include('partials.header')

        {{-- Konten halaman --}}
       <main class="container">
           @yield('content')
       </main>

       {{-- Footer --}}
       @include('partials.footer')
    </body>

    </html>
