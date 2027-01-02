=<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>LungsurIn</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Figtree:wght@400;500;600&display=swap">@vite('resources/js/app.js')
</head>

<body>
    <nav class="navbar navbar-dark site-nav mb-4">
        <div class="container"><a class="navbar-brand" href="/">LungsurIn</a>
            <div class="d-flex gap-2">
                @auth
                    <a class="btn btn-light btn-sm" href="{{ route('items.create') }}">+ Barang</a><a
                        class="btn btn-outline-light btn-sm" href="{{ route('items.mine') }}">Barangku</a>
                    @can('admin')
                        <a class="btn btn-outline-light btn-sm" href="{{ route('admin.index') }}">Admin</a>
                    @endcan
                    <form method="post" action="{{ route('logout') }}">@csrf<button
                            class="btn btn-warning btn-sm">Keluar</button></form>
                @else
                    <a class="btn btn-light btn-sm" href="{{ route('login') }}">Masuk</a><a
                        class="btn btn-outline-light btn-sm" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container pb-5">
        @if (session('ok'))
            <div class="alert alert-info">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</body>

</html>
