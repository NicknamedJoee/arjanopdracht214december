<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Overzicht Magazijn Jamin')</title>
    <link href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" rel="stylesheet">
    <style>
        table { width:100% }
        .icon { text-decoration:none; font-weight:700; }
        .pill { padding:.2rem .5rem; border-radius:999px; background:#eee; }
    </style>
</head>
<body class="container">
<main class="container">
    @yield('content')
</main>
</body>
</html>