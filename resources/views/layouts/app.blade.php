<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pencatatan Palet')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <nav>
            <ul><li><strong>DMX Pallet</strong></li></ul>
            <ul>
                <li><a href="{{ route('halo') }}">Halo</a></li>
            </ul>
        </nav>

        @yield('content')
    </main>
</body>
</html>
