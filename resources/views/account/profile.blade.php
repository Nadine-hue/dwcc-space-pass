<x-layouts.app title="My Profile">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">Account</p><h2>My Profile</h2></div></div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert"><strong>Changes could not be saved.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="sp-content-grid">
        <x-card title="Profile details">
            <form method="POST" action="{{ route('account.profile.update') }}" class="sp-form">@csrf @method('PUT')
                <label>Full name<input name="name" value="{{ old('name', $user->name) }}" required></label>
                <label>Email address<input value="{{ $user->email }}" disabled></label>
                <p class="sp-help">Email verification: <strong>{{ $user->hasVerifiedEmail() ? 'Verified' : 'Not verified' }}</strong></p>
                <label>Assigned role<input value="{{ $user->role?->name }}" disabled></label>
                @if($user->department)<label>School<input value="{{ $user->department->name }}" disabled></label>@endif
                @if($user->office)<label>Office<input value="{{ $user->office->name }}" disabled></label>@endif
                <x-button type="submit">Update profile</x-button>
            </form>
        </x-card>
        <x-card title="Account security">
            <h3>Change password</h3>
            <form method="POST" action="{{ route('account.password') }}" class="sp-form">@csrf @method('PUT')
                <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
                <label>New password<input type="password" name="password" autocomplete="new-password" required></label>
                <label>Confirm new password<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
                <x-button type="submit">Change password</x-button>
            </form>
        </x-card>
        @if($user->role?->code !== 'system_administrator')
            <x-card title="Request account deactivation">
                @if($deactivationRequests->isNotEmpty())
                    <h3>Deactivation request history</h3>
                    <ul>
                        @foreach($deactivationRequests as $deactivationRequest)
                            <li><strong>{{ $deactivationRequest->status }}</strong> · {{ $deactivationRequest->created_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}@if($deactivationRequest->review_notes) · {{ $deactivationRequest->review_notes }}@endif</li>
                        @endforeach
                    </ul>
                @endif
                @if($user->active && ! $deactivationRequests->contains(fn ($item) => in_array($item->status, ['Pending', 'Approved'], true)))
                    <p class="sp-help">Attach a screenshot or PDF supporting your request. If approved, a copy of your reservation history will be emailed before your account is deactivated.</p>
                    <form method="POST" action="{{ route('account.deactivation-requests.store') }}" class="sp-form" enctype="multipart/form-data" onsubmit="return confirm('Submit an account deactivation request?')">
                        @csrf
                        <label>Reason<textarea name="reason" minlength="8" maxlength="2000" required>{{ old('reason') }}</textarea></label>
                        <label>Screenshot or PDF proof<input type="file" name="proof" accept=".pdf,.png,.jpg,.jpeg,application/pdf,image/png,image/jpeg" required></label>
                        <x-button type="submit">Submit deactivation request</x-button>
                    </form>
                @endif
            </x-card>
        @endif
    </div>
</x-layouts.app>
