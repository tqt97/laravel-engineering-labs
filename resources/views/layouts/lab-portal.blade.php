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
    <a class="brand" href="{{ route('labs.portal') }}"><span class="brand-mark">L</span><span><span class="eyebrow">Laravel 13</span><strong>Engineering Lab</strong></span></a>
    <nav class="topbar-nav"><a href="{{ route('labs.portal') }}">Lab Portal</a><a href="{{ route('labs.failure.index') }}">Failure Labs</a></nav>
</header>
<main class="shell">@yield('content')</main>
<footer class="site-footer"><strong>Laravel Engineering Lab</strong><span>Học bằng invariant, failure evidence và trade-off.</span></footer>
</body>
</html>
