<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Course Catalog') | {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; background: #f5f6f8; color: #1f2933; }
        header { background: #1e3a5f; color: #fff; padding: 1rem 2rem; }
        header a { color: #fff; text-decoration: none; font-weight: 600; font-size: 1.2rem; }
        main { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        footer { text-align: center; color: #6b7280; font-size: .85rem; padding: 2rem 0; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem; }
        .card { background: #fff; border-radius: 8px; padding: 1.2rem; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .card h2 { margin: .3rem 0; font-size: 1.1rem; }
        .card a { color: #1e3a5f; }
        .code { font-size: .8rem; font-weight: 700; color: #6b7280; letter-spacing: .05em; }
        .badge { display: inline-block; font-size: .75rem; padding: .15rem .5rem; border-radius: 999px; }
        .open { background: #d1fae5; color: #065f46; }
        .closed { background: #fee2e2; color: #991b1b; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('courses.index') }}">Course Catalog</a>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>&copy; {{ date('Y') }} Course Catalog</footer>
</body>
</html>
