<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Sakurami Flowers'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <main class="min-h-screen flex flex-col items-center justify-center px-4 py-10"
          style="background-color: #faf7f0;">

        <a href="{{ route('home') }}" class="mb-8">
            <img
                src="{{ asset('images/Logotipo_Sakurami_flowers.png') }}"
                alt="Sakurami Flowers"
                class="w-40 h-auto"
            >
        </a>

        <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-lg rounded-xl">
            {{ $slot }}
        </div>

    </main>

</body>
</html>
