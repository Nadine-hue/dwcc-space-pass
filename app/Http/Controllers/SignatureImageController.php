<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignatureUploadRequest;
use App\Models\ApprovalActionDocument;
use App\Models\SignatureVersion;
use App\Services\SignatureImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SignatureImageController extends Controller
{
    public function store(SignatureUploadRequest $request, SignatureImageService $images): RedirectResponse
    {
        $images->replace($request->user(), $request->file('signature'));

        return redirect()->route('account.signature')->with('status', 'Signature image saved. Earlier versions remain in the approval record.');
    }

    public function show(Request $request, SignatureVersion $signatureVersion, SignatureImageService $images)
    {
        $actor = $request->user();
        $allowed = (int) $signatureVersion->user_id === (int) $actor->id;
        if (! $allowed) {
            $references = ApprovalActionDocument::query()->where('signature_version_id', $signatureVersion->id)
                ->with('action.request')->get();
            $allowed = $references->contains(fn ($reference) => $reference->action?->request
                && $actor->can('view', $reference->action->request));
        }
        abort_unless($allowed, 403);
        $attachment = $images->validated($signatureVersion);
        abort_unless($attachment, 404);

        return Storage::disk('local')->response($attachment->path, $attachment->original_name, [
            'Content-Type' => $attachment->detected_mime,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
            'Cache-Control' => 'private, no-store',
        ], 'inline');
    }
}
