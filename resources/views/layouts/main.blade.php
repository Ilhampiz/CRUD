<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        body { font-family: Arial; background: #f2f2f2; margin: 0; }
        nav {
            background: #2c3e50;
            padding: 15px;
            display: flex;
            gap: 25px;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover { color: #1abc9c; }

        .container {
            width: 80%;
            background: white;
            margin: 25px auto;
            padding: 20px;
            border-radius: 10px;
        }
        img.banner {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #2c3e50;
            color: gray;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about') }}">About</a>
    <a href="{{ route('contact') }}">Contact</a>
    <a href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
</nav>

<div class="container">
    @yield('content')
</div>

<footer>
    @Ilham Hafiz Maulana  
</footer>

</body>
</html>
