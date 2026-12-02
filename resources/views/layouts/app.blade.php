
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MyMarket</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Noto+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bawaan Breeze (dipakai halaman profil) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Gaya MyMarket --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body class="mm-body">
    <div class="mm-app">
        @include('layouts.sidebar')

        <main class="mm-main">
            @isset($header)
                <header class="mm-header">{{ $header }}</header>
            @endisset

            {{ $slot }}
        </main>
    </div>
</body>
</html>
