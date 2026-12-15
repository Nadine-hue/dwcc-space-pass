<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'DWCC Space Pass') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/dwcc-seal.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
@php($embeddedCalendar = request()->routeIs('calendar', 'schedule') && request()->boolean('embed'))
<body class="sp-body {{ request()->routeIs('dashboard') ? 'sp-dashboard-shell' : '' }} {{ request()->routeIs('dashboard') && auth()->user()?->role?->code === 'system_administrator' ? 'sp-system-admin-dashboard' : '' }} {{ $embeddedCalendar ? 'sp-embedded-calendar-body' : '' }}" data-notification-poll-url="{{ route('notifications.poll') }}" @auth data-inactivity-logout-url="{{ route('logout') }}" @endauth @if(request()->routeIs('notifications.index')) data-notification-list-page @endif>
    @if($embeddedCalendar)
        <main class="sp-main sp-calendar-embed-main" id="main-content">{{ $slot }}</main>
    @else
        <div class="sp-shell sp-top-shell">
            <x-header :title="$title ?? 'Space Pass'" />
            <main class="sp-main sp-top-main" id="main-content">{{ $slot }}</main>
        </div>
    @endif
    <script>document.addEventListener('contextmenu', event => event.preventDefault());</script>
    @stack('scripts')
</body>
</html>
