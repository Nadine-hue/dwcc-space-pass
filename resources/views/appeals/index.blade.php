@extends('layouts.app')

@section('title', 'Appeals')

@section('content')
    <div class="space-y-6">
        @include('components.review-management-tabs')
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">Request lifecycle</p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-800">Appeals</h1>
                <p class="mt-2 text-sm text-gray-600">Review rejected requests and appeal history.</p>
            </div>
        </header>

        @if(session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if($requester)
            <section class="rounded-2xl border border-gray-200/80 bg-white p-6 shadow-sm" aria-labelledby="my-requests-heading">
                <div class="mb-5 flex items-center justify-between border-b border-gray-100 pb-4">
                    <h2 class="text-lg font-semibold text-slate-800" id="my-requests-heading">My requests</h2>
                </div>

                @if($own->isEmpty())
                    <div class="mx-auto flex max-w-xl flex-col items-center rounded-xl border border-dashed border-gray-200 bg-gray-50/70 px-6 py-10 text-center">
                        <svg class="mb-3 h-10 w-10 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-width="1.7" stroke-linecap="round"></path>
                        </svg>
                        <h3 class="text-sm font-semibold text-slate-700">No rejected requests or appeals yet.</h3>
                        <p class="mt-1 text-sm leading-6 text-gray-500">Rejected requests and any appeal history will appear here.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-4 py-3" scope="col">Request</th>
                                    <th class="px-4 py-3" scope="col">Status</th>
                                    <th class="px-4 py-3" scope="col">Rejection</th>
                                    <th class="px-4 py-3" scope="col">Appeal</th>
                                    <th class="px-4 py-3" scope="col"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-slate-700">
                                @foreach($own as $record)
                                    @php $latest = $record->appeals->sortByDesc('id')->first(); @endphp
                                    <tr class="hover:bg-gray-50/70">
                                        <td class="px-4 py-3 font-medium text-slate-800">{{ $record->public_reference }} · {{ $record->title }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $record->status }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $record->rejection_reason ?: 'No reason recorded' }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $latest?->status ?? 'Not appealed' }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <a class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800" href="{{ route('appeals.show', $record) }}">View history</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif

        @if(auth()->user()->role?->code !== 'student')
            <section class="rounded-2xl border border-gray-200/80 bg-white p-6 shadow-sm" aria-labelledby="pending-appeals-heading">
                <div class="mb-5 flex items-center justify-between border-b border-gray-100 pb-4">
                    <h2 class="text-lg font-semibold text-slate-800" id="pending-appeals-heading">Pending Appeals</h2>
                </div>

                @if($review->isEmpty())
                    <div class="mx-auto flex max-w-xl flex-col items-center rounded-xl border border-dashed border-gray-200 bg-gray-50/70 px-6 py-10 text-center">
                        <svg class="mb-3 h-10 w-10 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-width="1.7" stroke-linecap="round"></path>
                        </svg>
                        <h3 class="text-sm font-semibold text-slate-700">No pending appeals assigned to you.</h3>
                        <p class="mt-1 text-sm leading-6 text-gray-500">New appeals that need your review will appear here.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-4 py-3" scope="col">Request</th>
                                    <th class="px-4 py-3" scope="col">Requester</th>
                                    <th class="px-4 py-3" scope="col">Request Type</th>
                                    <th class="px-4 py-3" scope="col">Facility Type</th>
                                    <th class="px-4 py-3" scope="col">Submitted</th>
                                    <th class="px-4 py-3" scope="col">Appeal Status</th>
                                    <th class="px-4 py-3" scope="col"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-slate-700">
                                @foreach($review as $record)
                                    @php($appeal = $record->appeals->sortByDesc('id')->first())
                                    <tr class="hover:bg-gray-50/70">
                                        <td class="px-4 py-3 font-medium text-slate-800">{{ $record->public_reference }}</td>
                                        <td class="px-4 py-3">{{ $record->requester?->name }}</td>
                                        <td class="px-4 py-3">{{ $record->type }}</td>
                                        <td class="px-4 py-3">{{ $record->type === 'Facility' ? $record->classification : '—' }}</td>
                                        <td class="px-4 py-3">{{ $appeal?->submitted_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td>
                                        <td class="px-4 py-3">{{ $appeal?->status }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <a class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800" href="{{ route('appeals.show', $record) }}">Review Appeal</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="rounded-2xl border border-gray-200/80 bg-white p-6 shadow-sm" aria-labelledby="resolved-appeals-heading">
                <div class="mb-5 flex items-center justify-between border-b border-gray-100 pb-4">
                    <h2 class="text-lg font-semibold text-slate-800" id="resolved-appeals-heading">Resolved Appeals</h2>
                </div>

                @if($resolved->isEmpty())
                    <div class="mx-auto flex max-w-xl flex-col items-center rounded-xl border border-dashed border-gray-200 bg-gray-50/70 px-6 py-10 text-center">
                        <svg class="mb-3 h-10 w-10 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-width="1.7" stroke-linecap="round"></path>
                        </svg>
                        <h3 class="text-sm font-semibold text-slate-700">No appeals personally resolved by you yet.</h3>
                        <p class="mt-1 text-sm leading-6 text-gray-500">Appeals you resolve will be listed here for future reference.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-4 py-3" scope="col">Request</th>
                                    <th class="px-4 py-3" scope="col">Requester</th>
                                    <th class="px-4 py-3" scope="col">Request Type</th>
                                    <th class="px-4 py-3" scope="col">Facility Type</th>
                                    <th class="px-4 py-3" scope="col">Submitted</th>
                                    <th class="px-4 py-3" scope="col">Appeal Status</th>
                                    <th class="px-4 py-3" scope="col"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-slate-700">
                                @foreach($resolved as $appeal)
                                    <tr class="hover:bg-gray-50/70">
                                        <td class="px-4 py-3 font-medium text-slate-800">{{ $appeal->request->public_reference }}</td>
                                        <td class="px-4 py-3">{{ $appeal->request->requester?->name }}</td>
                                        <td class="px-4 py-3">{{ $appeal->request->type }}</td>
                                        <td class="px-4 py-3">{{ $appeal->request->type === 'Facility' ? $appeal->request->classification : '—' }}</td>
                                        <td class="px-4 py-3">{{ $appeal->submitted_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</td>
                                        <td class="px-4 py-3">{{ $appeal->status }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <a class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-800" href="{{ route('appeals.show', $appeal->request) }}">View Appeal</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif
    </div>
@endsection
