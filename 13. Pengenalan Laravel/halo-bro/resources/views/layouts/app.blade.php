<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Halo Bro' }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ url('/halo-juga') }}">Halo Bro</a>
        <nav aria-label="Navigasi utama">
            <a href="{{ url('/halo') }}">Route langsung</a>
            <a href="{{ url('/halo-juga') }}">Controller &amp; view</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <p>Latihan routing, controller, dan view Laravel.</p>
    </footer>
</body>
</html>
