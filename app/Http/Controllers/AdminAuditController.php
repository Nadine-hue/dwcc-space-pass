<?php

namespace App\Http\Controllers;

use App\Models\AuditEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class AdminAuditController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'outcome' => ['nullable', 'in:success,failed,denied'],
        ]);
        $events = AuditEvent::query()->with('actor')
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters) {
                $term = trim($filters['search']);
                $query->where(function ($q) use ($term) {
                    $q->where('action', 'like', '%'.$term.'%')
                        ->orWhereHas('actor', fn ($actor) => $actor->where('name', 'like', '%'.$term.'%'));
                });
            })
            ->when(filled($filters['outcome'] ?? null), fn ($query) => $query->where('outcome', $filters['outcome']))
            ->orderByDesc('occurred_at')->orderByDesc('id')->paginate(30)->withQueryString();

        return view('admin.audit', compact('events', 'filters'));
    }
}
