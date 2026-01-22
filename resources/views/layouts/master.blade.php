<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Portfolio')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f4f6f8;
        }

        header {
            background: linear-gradient(90deg, #1abc9c, #16a085);
            padding: 20px 40px;
        }

        header nav {
            display: flex;
            gap: 20px;
        }

        header a {
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
            padding-bottom: 5px;
        }

        header a:hover {
            border-bottom: 2px solid #ffffff;
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 8px;
            min-height: 70vh;
        }

        footer {
            background: #34495e;
            color: #ecf0f1;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>
<body>

<header>
    <nav>
        <a href="{{ route('home') }}">Trang chủ</a>
        <a href="{{ route('projects') }}">Dự án</a>
        <a href="{{ route('contact') }}">Liên hệ</a>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer>
    <p>© 2026 | Portfolio cá nhân - Laravel</p>
</footer>

</body>
</html>
