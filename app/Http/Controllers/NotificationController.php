<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

final class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = Notification::query()
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)
            ->with(['request', 'requesterDecisionCycle'])
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function poll(Request $request): JsonResponse
    {
        $query = Notification::query()
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)
            ->with(['request', 'requesterDecisionCycle'])
            ->latest();
        $notifications = (clone $query)->paginate(15);

        return response()->json([
            'unread_count' => (clone $query)->whereNull('read_at')->count(),
            'html' => $request->boolean('list')
                ? view('notifications.partials.list', compact('notifications'))->render()
                : null,
        ]);
    }

    public function read(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless($notification->notifiable_type === User::class
            && (int) $notification->notifiable_id === (int) $request->user()->id, 403);
        if ($notification->read_at === null) $notification->forceFill(['read_at' => now()])->save();

        return back()->with('status', 'Notification marked as read.');
    }

    public function readAll(Request $request): RedirectResponse
    {
        Notification::query()->where('notifiable_type', User::class)
            ->where('notifiable_id', $request->user()->id)->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('status', 'Notifications marked as read.');
    }
}
