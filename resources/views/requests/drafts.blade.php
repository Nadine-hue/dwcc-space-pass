@php($drafts = $drafts ?? collect())
<x-layouts.app title="Request drafts">
    <div class="management-workspace requester-management-workspace">
    @include('components.request-management-tabs')
    <div class="management-header">
        <div><p class="management-breadcrumb">Request workspace</p><h2 class="management-title">Drafts</h2><p class="management-description">Drafts are saved to your account and do not reserve facilities or equipment.</p></div>
    </div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert">{{ $errors->first() }}</div>
    @endif
    <x-card class="management-card" title="Your saved drafts" :description="$drafts->count().' draft(s) saved to your account.'">
        <div class="sp-table-wrap">
            <table class="sp-table management-table">
                <thead><tr><th>Request</th><th>Type</th><th>Schedule</th><th>Last updated</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($drafts as $draft)
                        <tr>
                            <td><strong>{{ $draft->title ?: 'Untitled request' }}</strong><small>{{ $draft->public_reference ?? 'Draft' }}</small></td>
                            <td>{{ \App\Support\RequestDisplayClassification::label($draft) }}</td>
                            <td>{{ $draft->starts_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? 'Schedule not set' }}<small>{{ $draft->ends_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? '' }}</small></td>
                            <td>{{ $draft->updated_at?->format('M j, Y g:i A') }}</td>
                            <td>
                                <div class="sp-inline-actions">
                                    <a class="sp-button sp-button-secondary" href="{{ route('requests.edit', $draft) }}">Continue Draft</a>
                                    @include('requests.partials.delete-draft-action', ['draft' => $draft, 'returnTo' => 'drafts'])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state title="No draft requests" description="Saved drafts will appear here when you start a request." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
    </div>
</x-layouts.app>
