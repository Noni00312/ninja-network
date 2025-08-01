<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ninja Network | Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <nav>
            <h1><a href="/">Ninja Network</a></h1>
            <a href="{{ route('ninja.index') }}">All ninja</a>
            <a href="{{ route('ninja.create') }}">Create new ninja </a>
        </nav>
    </header>

    <main class="container">
        {{$slot}}
    </main>
</body>
</html>
