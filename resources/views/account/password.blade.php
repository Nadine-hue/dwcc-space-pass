<x-layouts.app title="Change temporary password">
    <div class="sp-content-heading">
        <div>
            <p class="sp-eyebrow">Account security</p>
            <h2>{{ $mustChangePassword ? 'Change your temporary password' : 'Change password' }}</h2>
            @if($mustChangePassword)
                <p class="sp-help">You must set your own password before using DWCC Space Pass.</p>
            @endif
        </div>
    </div>
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @unless($mustChangePassword)<a class="sp-button sp-button-secondary sp-form-back" href="{{ route('account.profile') }}">Back to profile</a>@endunless
    <x-card title="Account password">
        <form method="POST" action="{{ route('account.password') }}" class="sp-form" data-auth-form>
            @csrf @method('PUT')
            <label>{{ $mustChangePassword ? 'Current temporary password' : 'Current password' }}<span class="sp-password-control"><input type="password" name="current_password" autocomplete="current-password" required><button type="button" class="sp-password-toggle" data-password-toggle aria-label="Show password">Show</button></span></label>
            <label>New password<span class="sp-password-control"><input type="password" name="password" autocomplete="new-password" required><button type="button" class="sp-password-toggle" data-password-toggle aria-label="Show password">Show</button></span><span class="sp-password-hint">At least 8 characters, including uppercase, lowercase, and a number.</span></label>
            <label>Confirm new password<span class="sp-password-control"><input type="password" name="password_confirmation" autocomplete="new-password" required><button type="button" class="sp-password-toggle" data-password-toggle aria-label="Show password">Show</button></span></label>
            <x-button type="submit" data-loading-label="Saving password…">Save new password</x-button>
        </form>
    </x-card>
</x-layouts.app>
