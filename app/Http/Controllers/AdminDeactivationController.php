<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewDeactivationRequest;
use App\Models\DeactivationRequest;
use App\Services\DeactivationRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class AdminDeactivationController extends Controller
{
    public function index(): View
    {
        return view('admin.deactivation-requests.index', [
            'requests' => DeactivationRequest::query()
                ->with(['user.role', 'user.department', 'user.office', 'proofAttachment'])
                ->whereIn('status', ['Pending', 'Approved'])
                ->latest()->paginate(20),
        ]);
    }

    public function proof(
        DeactivationRequest $deactivationRequest,
        DeactivationRequestService $service,
    ): StreamedResponse {
        $attachment = $service->proof($deactivationRequest);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name, [
            'Content-Type' => $attachment->detected_mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function approve(
        ReviewDeactivationRequest $request,
        DeactivationRequest $deactivationRequest,
        DeactivationRequestService $service,
    ): RedirectResponse {
        $service->approve(
            $request->user(),
            $deactivationRequest,
            $request->validated('review_notes'),
            $request->validated('password'),
        );

        return back()->with('status', 'The booking history was emailed and the account was deactivated.');
    }

    public function reject(
        ReviewDeactivationRequest $request,
        DeactivationRequest $deactivationRequest,
        DeactivationRequestService $service,
    ): RedirectResponse {
        $service->reject(
            $request->user(),
            $deactivationRequest,
            $request->validated('review_notes'),
            $request->validated('password'),
        );

        return back()->with('status', 'The deactivation request was rejected.');
    }
}
