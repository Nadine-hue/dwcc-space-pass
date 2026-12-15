<?php
namespace App\Http\Controllers;
use App\Http\Requests\PasswordChangeRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\SignatureUploadRequest;
use App\Http\Requests\SubmitDeactivationRequest;
use App\Services\DeactivationRequestService;
use App\Services\SignatureImageService;
use App\Models\SignatureVersion;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function edit(): View
    {
        $user = request()->user()->loadMissing(['role', 'department', 'office']);
        return view('account.profile', [
            'user' => $user,
            'deactivationRequests' => $user->deactivationRequests()->latest()->get(),
        ]);
    }

    public function passwordForm(): View
    {
        return view('account.password', ['mustChangePassword' => (bool) request()->user()->must_change_password]);
    }

    public function signature(SignatureImageService $images): View
    {
        abort_unless(SignatureUploadRequest::canRegister(request()->user()), 403);
        $currentSignature = null;
        $signatureError = null;
        try {
            $currentSignature = $images->current(request()->user());
        } catch (ValidationException) {
            $signatureError = 'The current signature image failed its integrity check. Upload a new image before approving.';
        }

        return view('account.signature', [
            'user' => request()->user(), 'currentSignature' => $currentSignature,
            'signatureError' => $signatureError,
            'signatureVersions' => SignatureVersion::query()->where('user_id', request()->user()->id)
                ->orderByDesc('version_number')->get(),
        ]);
    }
    public function update(ProfileUpdateRequest $request): RedirectResponse { $request->user()->update(['name'=>$request->string('name')->trim()->toString()]); return back()->with('status','Profile updated.'); }
    public function password(PasswordChangeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $required = (bool) $user->must_change_password;
        $user->forceFill([
            'password' => $request->string('password')->toString(),
            'must_change_password' => false,
            'remember_token' => Str::random(60),
        ])->save();
        $request->session()->regenerate();

        return $required
            ? redirect()->route('dashboard')->with('status', 'Password changed. Your account is ready.')
            : back()->with('status', 'Password changed.');
    }

    public function requestDeactivation(
        SubmitDeactivationRequest $request,
        DeactivationRequestService $service,
    ): RedirectResponse {
        $service->submit(
            $request->user(),
            $request->validated('reason'),
            $request->file('proof'),
        );

        return back()->with('status', 'Your account deactivation request was sent to the System Administrator.');
    }
}
