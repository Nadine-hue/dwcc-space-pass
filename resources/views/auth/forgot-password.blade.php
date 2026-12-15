<x-auth.layout title="Reset password" :back-url="route('login')" back-label="Back to Sign In"><div class="sp-auth-card"><p class="sp-eyebrow">Account recovery</p><h1>Reset your password</h1><p class="sp-lede">Enter your institutional email. The application will not reveal whether an account exists. Local development uses the configured mail transport.</p>
@if(session('status'))
    <div class="sp-alert sp-alert-success">{{ session('status') }}</div>
@endif
@if($errors->any())
    <div class="sp-alert sp-alert-error">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('password.email') }}" class="sp-form" data-auth-form>@csrf<label>Email<input name="email" type="email" required autocomplete="email"></label><x-button type="submit" data-loading-label="Requesting…">Request reset message</x-button></form></div></x-auth.layout>
