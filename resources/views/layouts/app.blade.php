<!-- Главный layout -->
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Blog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 20px; }
        .navbar { margin-bottom: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-sm navbar-dark bg-dark" aria-label="Navbar"> 
        <div class="container-fluid"> 
            <a class="navbar-brand" href="{{ route('home') }}">Главная</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation"> 
                <span class="navbar-toggler-icon"></span> 
            </button> 
            <div class="collapse navbar-collapse" id="navbar"> 
                <ul class="navbar-nav ms-auto mb-2 mb-sm-0">
                    @auth
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ route('posts.create') }}">Создать статью</a>
                        </li> 
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ route('posts.index') }}">Все статьи</a>
                        </li> 
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ route('dashboard') }}">Профиль</a>
                        </li> 
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Выйти</button>
                        </form>
                    @else
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ route('posts.index') }}">Все статьи</a>
                        </li> 
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ route('login') }}">Вход</a>
                        </li> 
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ route('register') }}">Регистрация</a>
                        </li> 
                    @endauth

            </div> 
        </div> 
    </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>