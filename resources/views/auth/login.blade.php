<x-auth.layout title="Sign in" :back-url="route('landing')" back-label="Back to Home">
    <div class="sp-auth-card">
        <p class="sp-eyebrow">Welcome back</p>
        <h1>Sign in to Space Pass</h1>
        <p class="sp-lede">Use your institutional account to continue.</p>
        @if(session('status'))
            <div class="sp-alert sp-alert-success">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="sp-alert sp-alert-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('login') }}" class="sp-form" data-auth-form>
            @csrf
            <label>Email<input name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
            <label>Password<span class="sp-password-control"><input name="password" type="password" required autocomplete="current-password"><button type="button" class="sp-password-toggle" data-password-toggle aria-label="Show password">Show</button></span></label>
            <label class="sp-check-field"><input type="checkbox" name="remember" value="1"> Remember me</label>
            <x-button type="submit" data-loading-label="Signing in…">Sign in</x-button>
        </form>
        <p class="sp-auth-link"><a href="{{ route('password.request') }}">Forgot password?</a></p>
        <p class="sp-auth-link">New student? <a href="{{ route('register') }}">Create an account</a></p>
    </div>
</x-auth.layout>
