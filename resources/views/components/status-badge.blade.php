@props(['tone' => null])
@php
    $status = trim(strip_tags((string) $slot));
    $statusTone = match ($status) {
        'Approved', 'Booked', 'Completed', 'Completed/Successful', 'Self-endorsed' => 'success',
        'Submitted', 'Pending Approval', 'Awaiting Requester Decision', 'Appeal Pending',
        'Endorsed', 'Ongoing', 'Items Reviewed' => 'warning',
        'Returned for Revision', 'Ongoing Due Process' => 'orange',
        'Rejected', 'Revoked', 'Cancelled' => 'danger',
        'Draft', 'Expired' => 'neutral',
        default => $tone ?? 'neutral',
    };
@endphp
<span {{ $attributes->merge(['class' => 'sp-badge sp-badge-'.$statusTone]) }}>{{ $slot }}</span>
