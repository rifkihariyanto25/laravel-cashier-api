<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Produk') - Laci</title>
    <link rel="icon" href="{{ asset('ikon.png') }}">
    <link rel="stylesheet" href="{{ asset('laci.css') }}">
</head>
<body>
    <main>
        <div class="kepala">
            <h1>@yield('title', 'Produk')</h1>
            @yield('aksi')
        </div>

        @if(session('success'))
            <p class="pesan" role="status">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
