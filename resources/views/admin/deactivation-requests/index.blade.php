<x-layouts.app title="Deactivation requests">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">System Administrator</p><h2>Account deactivation requests</h2><p class="sp-lede">Review the submitted reason and private proof. Approval emails the requestor's reservation history before deactivation.</p></div></div>
    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert"><strong>Review action could not be completed.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <section class="sp-card sp-table-card">
        <div class="sp-table-wrap"><table class="sp-table"><thead><tr><th>Requestor</th><th>Reason and proof</th><th>Status</th><th>Review</th></tr></thead><tbody>
        @forelse($requests as $deactivationRequest)
            <tr>
                <td><strong>{{ $deactivationRequest->user?->name }}</strong><small>{{ $deactivationRequest->user?->email }}</small><small>{{ $deactivationRequest->user?->role?->name }}</small><small>{{ $deactivationRequest->user?->department?->name ?? $deactivationRequest->user?->office?->name }}</small></td>
                <td>{{ $deactivationRequest->reason }}<small><a href="{{ route('admin.deactivation-requests.proof', $deactivationRequest) }}">Download private proof</a></small></td>
                <td><span class="sp-badge">{{ $deactivationRequest->status }}</span><small>Submitted {{ $deactivationRequest->created_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</small>@if($deactivationRequest->history_sent_at)<small>History emailed {{ $deactivationRequest->history_sent_at->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</small>@endif</td>
                <td>
                    <form method="POST" action="{{ route('admin.deactivation-requests.approve', $deactivationRequest) }}" class="sp-accountability-form" onsubmit="return confirm('Email the booking history and deactivate this account?')">@csrf
                        <label>Review notes<textarea name="review_notes" minlength="8" maxlength="2000" required></textarea></label>
                        <label>Confirm with your password<input type="password" name="password" autocomplete="current-password" required></label>
                        <button class="sp-button sp-button-primary" type="submit">Approve and deactivate</button>
                    </form>
                    @if($deactivationRequest->status === 'Pending')
                        <form method="POST" action="{{ route('admin.deactivation-requests.reject', $deactivationRequest) }}" class="sp-accountability-form" onsubmit="return confirm('Reject this deactivation request?')">@csrf
                            <label>Reason for rejection<textarea name="review_notes" minlength="8" maxlength="2000" required></textarea></label>
                            <label>Confirm with your password<input type="password" name="password" autocomplete="current-password" required></label>
                            <button class="sp-button sp-button-secondary" type="submit">Reject request</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4"><x-empty-state title="No deactivation requests" description="There are no requests awaiting email delivery or review." /></td></tr>
        @endforelse
        </tbody></table></div>
        {{ $requests->links() }}
    </section>
</x-layouts.app>
