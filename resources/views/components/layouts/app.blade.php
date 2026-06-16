<!doctype html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Livewire CRUD</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('articles.index') }}" class="navbar-brand">
            Livewire CRUD Blog
        </a>

        <a href="{{ route('articles.create') }}" class="btn btn-primary btn-sm">
            Nuovo articolo
        </a>
    </div>
</nav>

<main class="container py-5">
    {{ $slot }}
</main>

@livewireScripts

</body>
</html>