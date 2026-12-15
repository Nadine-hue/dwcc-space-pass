<x-auth.layout title="Verify email"><div class="sp-auth-card"><p class="sp-eyebrow">One more step</p><h1>Verify your email</h1><p class="sp-lede">A verification message was requested through the configured local mail transport. If the log mailer is active, inspect <code>storage/logs/laravel.log</code> on this machine.</p>
@if(session('status'))
    <div class="sp-alert sp-alert-success">{{ session('status') }}</div>
@endif
<form method="POST" action="{{ route('verification.send') }}">@csrf<x-button type="submit">Request verification message</x-button></form><form method="POST" action="{{ route('logout') }}" class="sp-auth-link">@csrf<button class="sp-link-button">Sign out</button></form></div></x-auth.layout>
