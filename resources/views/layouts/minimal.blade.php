<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Classe Marion Bêche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    @livewireStyles
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" type="text/css" href="/css/mystero.css">
    <script src="{{ mix('js/app.js') }}" defer></script>
</head>
<body>

    @auth
        @livewire('navigation-menu')
    @endauth

    @yield('content')
    @livewireScripts
</body>
</html>
