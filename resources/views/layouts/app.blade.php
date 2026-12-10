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

    @stack('styles')

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            background-color: #faf7f0;
            color: #514740;
        }
    </style>
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen" style="background-color: #faf7f0;">

        @include('layouts.navigation')

        @isset($header)
            <header style="background-color: #faf7f0;">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot ?? '' }}

            @yield('content')
        </main>

    </div>

    @stack('scripts')

</body>
</html>
