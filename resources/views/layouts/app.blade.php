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
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('customers.index') }}">Customer</a></li>
                <li><a href="{{ route('transactions.index') }}">Transaksi</a></li>
            </ul>
        </nav>

        @if (session('success'))
            <article style="background:#d1f2d9;color:#14532d">{{ session('success') }}</article>
        @endif
        @if (session('error'))
            <article style="background:#f8d7da;color:#7f1d1d">{{ session('error') }}</article>
        @endif

        @yield('content')
    </main>
</body>
</html>
