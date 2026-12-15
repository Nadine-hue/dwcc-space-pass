<?php

namespace App\Http\Controllers;

use App\Models\Request as SpaceRequest;
use App\Services\RequestLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class RevocationController extends Controller
{
    public function revoke(Request $httpRequest, SpaceRequest $request, RequestLifecycleService $lifecycle): RedirectResponse
    {
        $lifecycle->revoke($httpRequest->user(), $request, $this->validatedAction($httpRequest));
        return redirect()->route('requests.show', $request)->with('status', 'Approval revoked.');
    }

    public function cancel(Request $httpRequest, SpaceRequest $request, RequestLifecycleService $lifecycle): RedirectResponse
    {
        $lifecycle->cancel($httpRequest->user(), $request, $this->validatedAction($httpRequest));
        return redirect()->route('requests.show', $request)->with('status', 'Request cancelled.');
    }

    private function validatedAction(Request $httpRequest): array
    {
        return $httpRequest->validate([
            'optimistic_version' => ['required', 'integer', 'min:0'],
            'password' => ['required', 'string'], 'confirmation' => ['accepted'],
            'reason' => ['required', 'string', 'min:8', 'max:5000'],
        ]);
    }
}
