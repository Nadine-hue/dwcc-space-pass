<x-layouts.app title="Electronic Signature">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">Account</p><h2>Electronic Signature</h2><p class="sp-help">Manage the image that can accompany your future password-confirmed approval decisions.</p></div></div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if($signatureError)<div class="sp-alert sp-alert-error" role="alert">{{ $signatureError }}</div>@endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert"><strong>Signature could not be saved.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="sp-content-grid">
        <x-card title="Current signature">
            @if($currentSignature)
                <p><strong>Registered</strong> · Version {{ $currentSignature->version_number }}</p>
                <p class="sp-help">Registered {{ $currentSignature->uploaded_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'time unavailable' }}</p>
                <img class="sp-signature-preview" src="{{ route('account.signature.image', $currentSignature) }}" alt="Your current signature image" loading="lazy">
            @else
                <p><strong>{{ $signatureVersions->isNotEmpty() ? 'Current image unavailable' : 'No signature registered' }}</strong></p>
                <p class="sp-help">{{ $signatureVersions->isNotEmpty() ? 'Register a replacement to use a current image.' : 'Upload your own PNG or JPEG image to register a signature for future approval actions.' }}</p>
            @endif
            <button class="sp-button sp-button-primary" type="button" data-signature-dialog-open>{{ $signatureVersions->isNotEmpty() ? 'Replace Signature' : 'Upload Signature' }}</button>
        </x-card>
        <x-card title="Security and history">
            <p class="sp-help">Registration requires your current password and explicit consent. Uploading an image does not approve a request. Earlier image versions and approval evidence remain preserved when you replace your image.</p>
            @if($signatureVersions->isNotEmpty())
                <h3>Signature version history</h3>
                <ul>@foreach($signatureVersions as $signatureVersion)
                    <li>Version {{ $signatureVersion->version_number }} · Registered {{ $signatureVersion->uploaded_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'time unavailable' }} · {{ $signatureVersion->active ? 'Current' : 'Replaced' }} · <a href="{{ route('account.signature.image', $signatureVersion) }}" target="_blank" rel="noopener">View image</a></li>
                @endforeach</ul>
            @endif
        </x-card>
    </div>
    <dialog class="sp-confirm-dialog sp-signature-dialog" data-signature-dialog aria-labelledby="signature-dialog-title"
    @if($errors->any())
         data-reopen-on-error
    @endif
    >
        <h3 id="signature-dialog-title">{{ $signatureVersions->isNotEmpty() ? 'Replace Signature' : 'Upload Signature' }}</h3>
        <p>Select your own PNG or JPEG image, up to 2 MiB. The selected image is previewed before you save.</p>
        <form method="POST" action="{{ route('account.signature.store') }}" enctype="multipart/form-data" class="sp-form" data-signature-form>@csrf
            <label>Signature image<input type="file" name="signature" accept="image/png,image/jpeg" data-signature-file required></label>
            <img class="sp-signature-preview" data-signature-preview alt="Selected signature image preview" hidden>
            <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
            <label class="sp-check-field"><input type="checkbox" name="consent" value="1" required> I consent to store this image as my own signature image for future approval actions. Replacing it will not change earlier approval evidence.</label>
            <div class="sp-dialog-actions"><button type="button" class="sp-button sp-button-secondary" data-signature-dialog-close>Cancel</button><x-button type="submit">{{ $signatureVersions->isNotEmpty() ? 'Replace Signature' : 'Save Signature' }}</x-button></div>
        </form>
    </dialog>
</x-layouts.app>
