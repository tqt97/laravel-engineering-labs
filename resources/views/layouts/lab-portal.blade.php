<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Laravel Engineering Lab')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="topbar">
    <div>
        <span class="eyebrow">Laravel 13 · Engineering Lab</span>
        <strong>Executable Failure Labs</strong>
    </div>
    <a href="{{ route('labs.failure.index') }}">Lab Portal</a>
</header>
<main class="shell">@yield('content')</main>
</body>
</html>
