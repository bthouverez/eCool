<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title')</title>

        <!-- Fonts -->
        <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        @if(env('APP_ENV') == 'local')
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link href="/css/app.css" rel="stylesheet">
            <script type="module" src="/js/app.js"></script>
        @endif
        <style>
            body {
                font-family: 'Nunito', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900 sm:items-center sm:pt-0">
{{--                @livewire('navigation-menu')--}}
                @yield('main')
        </div>
    </body>
</html>
