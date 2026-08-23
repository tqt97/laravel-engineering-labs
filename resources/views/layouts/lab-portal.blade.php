<!doctype html>
<html lang="vi" data-theme="system">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', 'Laravel Engineering Lab')</title>
    <meta name="description" content="@yield('description', 'Laravel Engineering Lab — executable training labs cho Design Pattern, reliability và system architecture.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    @stack('styles')
</head>
<body class="@yield('body-class')">
<a class="skip-link" href="#main-content">Bỏ qua điều hướng</a>
<header class="topbar" data-layout-header>
    <a class="brand" href="{{ route('labs.portal') }}">
        <span class="brand-mark" aria-hidden="true">L</span>
        <span><span class="eyebrow">Laravel 13</span><strong>Engineering Lab</strong></span>
    </a>
    <div class="topbar-actions">
        <button class="icon-button" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối" title="Đổi giao diện sáng/tối">
            <span aria-hidden="true" data-theme-icon>◐</span>
        </button>
        <button class="icon-button mobile-nav-toggle" type="button" data-mobile-nav-toggle aria-expanded="false" aria-controls="primary-navigation" aria-label="Mở điều hướng">
            <span aria-hidden="true">☰</span>
        </button>
        <nav id="primary-navigation" class="topbar-nav" data-primary-nav aria-label="Điều hướng chính">
            <a href="{{ route('labs.portal') }}">Lab Portal</a>
            <a href="{{ route('labs.failure.index') }}">Failure Labs</a>
        </nav>
    </div>
</header>
@if(trim($__env->yieldContent('breadcrumbs')) !== '')
    <div class="breadcrumb-shell">@yield('breadcrumbs')</div>
@endif
<main id="main-content" class="shell">
    @yield('content')
</main>
<footer class="site-footer">
    <div><strong>Laravel Engineering Lab</strong><span>Học bằng invariant, failure evidence và trade-off.</span></div>
    <span class="footer-meta">TuanTQ · Laravel 13</span>
</footer>
@stack('scripts')
</body>
</html>
