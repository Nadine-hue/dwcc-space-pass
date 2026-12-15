<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'DWCC Space Pass'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="sp-body" data-notification-poll-url="{{ route('notifications.poll') }}" @auth data-inactivity-logout-url="{{ route('logout') }}" @endauth @if(request()->routeIs('notifications.index')) data-notification-list-page @endif>
    @php($legacyTitle = trim($__env->yieldContent('title', 'Space Pass')))
    <div class="sp-shell sp-top-shell">
        <x-header :title="$legacyTitle" />
        <main class="sp-main sp-top-main" id="main-content">@yield('content')</main>
    </div>
    <script>document.addEventListener('contextmenu', event => event.preventDefault());</script>
    @stack('scripts')
</body>
</html>
