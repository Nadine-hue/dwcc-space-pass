<?php

namespace App\Http\Controllers;

use App\Http\Requests\NotifyReservationAbsenceRequest;
use App\Http\Requests\RecordReservationAttendanceRequest;
use App\Models\Request as SpaceRequest;
use App\Services\RequestAttendanceService;
use Illuminate\Http\RedirectResponse;

final class RequestAttendanceController extends Controller
{
    public function notifyAbsence(
        NotifyReservationAbsenceRequest $request,
        SpaceRequest $spaceRequest,
        RequestAttendanceService $attendance,
    ): RedirectResponse {
        $attendance->notifyAbsence($request->user(), $spaceRequest, $request->validated('notes'));

        return redirect()->route('requests.show', $spaceRequest)
            ->with('status', 'Your absence notice was sent to the managing custodians.');
    }

    public function recordAttendance(
        RecordReservationAttendanceRequest $request,
        SpaceRequest $spaceRequest,
        RequestAttendanceService $attendance,
    ): RedirectResponse {
        $attendance->recordAttendance(
            $request->user(),
            $spaceRequest,
            $request->validated('password'),
        );

        return redirect()->route('requests.show', $spaceRequest)
            ->with('status', 'Attendance was recorded.');
    }

    public function recordNoShow(
        RecordReservationAttendanceRequest $request,
        SpaceRequest $spaceRequest,
        RequestAttendanceService $attendance,
    ): RedirectResponse {
        $attendance->recordNoShow($request->user(), $spaceRequest, $request->validated('password'), $request->validated('notes'));

        return redirect()->route('requests.show', $spaceRequest)
            ->with('status', 'The reservation was recorded as a no-show and its availability was released.');
    }
}
