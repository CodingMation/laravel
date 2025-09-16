<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sythe - @yield('title', 'Website')</title>
    <link rel="stylesheet" href="{{ asset('/css/style.css') }}">
    @stack('style');
</head>

<body>
    <header>
        <h1>Sythe</h1>
    </header>
    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('posts') }}">Post</a>
    </nav>
    <main>
        <article>
            @hasSection ('content')
                @yield('content')
            @else
                <h2>No Content Found</h2>
            @endif

        </article>
        <aside>
            @section('sidebar')
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}">About</a>
                    </li>
                    <li>
                        <a href="{{ route('posts') }}">Post</a>
                    </li>
                </ul>
            @show
        </aside>
    </main>
    <footer>
        sythe@2025
    </footer>
</body>
@stack('script');
</html>
