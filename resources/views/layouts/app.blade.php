<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
        }

        header {
            background: #2f3640;
            color: #fff;
            padding: 15px;
        }

        nav a {
            color: #fff;
            margin-right: 15px;
            text-decoration: none;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
        }

        button {
            background: #0984e3;
            border: none;
            color: #fff;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #74b9ff;
        }
    </style>
</head>
<body>

<header>
    <nav>
        <a href="/">Главная</a>

        @auth
            <a href="/dashboard">Профиль</a>

            <form action="/logout" method="POST" style="display:inline">
                @csrf
                <button>Выйти</button>
            </form>
        @else
            <a href="/login">Вход</a>
            <a href="/register">Регистрация</a>
        @endauth
    </nav>
</header>

<div class="container">
    @yield('content')
</div>

</body>
</html>
