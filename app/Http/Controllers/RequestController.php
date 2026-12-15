<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveEquipmentDraftRequest;
use App\Http\Requests\SaveFacilityDraftRequest;
use App\Http\Requests\SaveReservationDraftRequest;
use App\Http\Requests\SaveServiceDraftRequest;
use App\Http\Requests\UpdateRequestDraftRequest;
use App\Models\IdempotencyKey;
use App\Models\Request as SpaceRequest;
use App\Models\RequestDocument;
use App\Models\Resource;
use App\Services\EquipmentPickerCatalog;
use App\Services\RequestApprovalService;
use App\Services\RequestDetailsPresenter;
use App\Services\RequestDocumentService;
use App\Services\RequestDraftService;
use App\Services\RequestSubmissionService;
use App\Services\ResourceManagementService;
use App\Services\SignatureImageService;
use App\Support\RequestNavigationContext;
use App\Support\RequestStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RequestController extends Controller
{
    public function index(HttpRequest $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(['Facility', 'Equipment', 'Service'])],
            'status' => ['nullable', Rule::in(RequestStatus::ALL)],
            'schedule_from' => ['nullable', 'date_format:Y-m-d'],
            'schedule_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:schedule_from'],
        ]);
        $filters['search'] = trim($filters['search'] ?? '');
        $owned = SpaceRequest::query()->whereNull('parent_request_id')
            ->where('requester_id', $request->user()->id)
            ->where('status', '!=', 'Draft');
        if ($filters['search'] !== '') {
            $term = '%'.$filters['search'].'%';
            $owned->where(fn (Builder $query) => $query->where('public_reference', 'like', $term)
                ->orWhere('title', 'like', $term)
                ->orWhereHas('facilityResource', fn (Builder $resource) => $resource
                    ->where('name', 'like', $term)->orWhere('code', 'like', $term))
                ->orWhereHas('serviceResource', fn (Builder $resource) => $resource
                    ->where('name', 'like', $term)->orWhere('code', 'like', $term))
                ->orWhereHas('items.resource', fn (Builder $resource) => $resource
                    ->where('name', 'like', $term)->orWhere('code', 'like', $term))
                ->orWhereHas('linkedChild.items.resource', fn (Builder $resource) => $resource
                    ->where('name', 'like', $term)->orWhere('code', 'like', $term)));
        }
        if (filled($filters['type'] ?? null)) {
            $owned->where('type', $filters['type']);
        }
        if (filled($filters['status'] ?? null)) {
            $owned->where('status', $filters['status']);
        }
        if (filled($filters['schedule_from'] ?? null)) {
            $owned->whereDate('starts_at', '>=', $filters['schedule_from']);
        }
        if (filled($filters['schedule_to'] ?? null)) {
            $owned->whereDate('starts_at', '<=', $filters['schedule_to']);
        }
        $records = $owned->with(['facilityResource', 'serviceResource', 'items.resource', 'linkedChild.items.resource'])
            ->latest('id')->paginate(15)->appends(array_filter($filters, fn ($value) => filled($value)));

        return view('requests.index', ['requests' => $records, 'filters' => $filters]);
    }

    public function drafts(HttpRequest $request)
    {
        $records = SpaceRequest::query()->whereNull('parent_request_id')->where('requester_id', $request->user()->id)->where('status', 'Draft')
            ->with(['facilityResource', 'serviceResource', 'items.resource', 'linkedChild.items.resource'])->latest()->get();

        return view('requests.drafts', ['drafts' => $records]);
    }

    public function createFacility(ResourceManagementService $inventory)
    {
        return $this->createReservation($inventory);
    }

    public function createEquipment(ResourceManagementService $inventory)
    {
        return $this->createReservation($inventory);
    }

    public function createService(): View
    {
        return view('requests.form', [
            'kind' => 'Service',
            'services' => $this->activeServices(),
        ]);
    }

    public function createReservation(ResourceManagementService $inventory)
    {
        return view('requests.form', [
            'kind' => 'Reservation',
            'facilities' => $this->activeFacilities(),
            'equipment' => $this->equipmentForRequestPicker($inventory),
        ]);
    }

    public function storeReservation(SaveReservationDraftRequest $request, RequestDraftService $service,
        RequestDocumentService $documents, RequestSubmissionService $submission): RedirectResponse
    {
        return $this->save($request, null, $service, $documents, $submission, 'Reservation');
    }

    public function storeFacility(SaveFacilityDraftRequest $request, RequestDraftService $service, RequestDocumentService $documents, RequestSubmissionService $submission): RedirectResponse
    {
        return $this->save($request, null, $service, $documents, $submission, 'Facility');
    }

    public function storeEquipment(SaveEquipmentDraftRequest $request, RequestDraftService $service, RequestDocumentService $documents, RequestSubmissionService $submission): RedirectResponse
    {
        return $this->save($request, null, $service, $documents, $submission, 'Equipment');
    }

    public function storeService(SaveServiceDraftRequest $request, RequestDraftService $service,
        RequestDocumentService $documents, RequestSubmissionService $submission): RedirectResponse
    {
        return $this->save($request, null, $service, $documents, $submission, 'Service');
    }

    public function edit(SpaceRequest $request, ResourceManagementService $inventory)
    {
        abort_unless(request()->user()->can('update', $request), 403);
        $kind = in_array($request->type, ['Facility', 'Equipment'], true) ? 'Reservation' : $request->type;

        return view('requests.form', [
            'kind' => $kind,
            'request' => $request->load(['facilities', 'facilityResource', 'serviceResource', 'items.resource', 'linkedChild.items.resource', 'linkedChild.parent']),
            'facilities' => $this->activeFacilities(),
            'services' => $this->activeServices(),
            'equipment' => $kind === 'Reservation' ? $this->equipmentForRequestPicker($inventory) : collect(),
        ]);
    }

    private function activeFacilities(): \Illuminate\Database\Eloquent\Collection
    {
        return Resource::query()->with('office')->where('kind', 'Facility')->where('active', true)
            ->whereHas('office', fn (Builder $office) => $office->where('active', true))
            ->orderBy('name')->get();
    }

    private function activeServices(): \Illuminate\Database\Eloquent\Collection
    {
        return Resource::query()->with('office')->where('kind', 'Service')->where('active', true)
            ->whereHas('office', fn (Builder $office) => $office->where('code', 'LIGHTS_SOUNDS')
                ->where('active', true)
                ->whereHas('managerRole', fn (Builder $role) => $role->where('code', 'isso_lights_sounds')))
            ->orderBy('name')->get();
    }

    private function equipmentForRequestPicker(ResourceManagementService $inventory): Collection
    {
        return app(EquipmentPickerCatalog::class)->groups($inventory);
    }

    public function update(UpdateRequestDraftRequest $form, SpaceRequest $request, RequestDraftService $service, RequestDocumentService $documents, RequestSubmissionService $submission): RedirectResponse
    {
        return $this->save($form, $request, $service, $documents, $submission, $request->type);
    }

    public function show(HttpRequest $httpRequest, SpaceRequest $request, RequestApprovalService $approvals,
        SignatureImageService $images, RequestDetailsPresenter $presenter)
    {
        abort_unless($httpRequest->user()->can('view', $request), 403);
        $root = $request->parent ?: $request;
        $fallback = (int) $root->requester_id === (int) $httpRequest->user()->id ? 'requests' : null;
        $context = RequestNavigationContext::resolve($httpRequest->user(), $httpRequest->query('from'), $fallback);

        return view('requests.show', $presenter->present($root, $httpRequest->user(), $approvals, $images)
            + ['navigationContext' => $context]);
    }

    public function viewDocument(HttpRequest $httpRequest, SpaceRequest $request, RequestDocument $document, RequestDocumentService $documents)
    {
        return $this->serveDocument($httpRequest, $request, $document, $documents, 'inline');
    }

    public function download(HttpRequest $httpRequest, SpaceRequest $request, RequestDocument $document, RequestDocumentService $documents)
    {
        return $this->serveDocument($httpRequest, $request, $document, $documents, 'attachment');
    }

    private function serveDocument(HttpRequest $httpRequest, SpaceRequest $request, RequestDocument $document,
        RequestDocumentService $documents, string $disposition)
    {
        abort_unless($httpRequest->user()->can('view', $request), 403);
        abort_unless((int) $document->request_id === (int) $request->id, 404);
        $attachment = $documents->currentAttachment($request, $document->load('currentVersion.attachments'));
        abort_unless($attachment, 404);

        return Storage::disk('local')->response($attachment->path, $attachment->original_name, [
            'Content-Type' => $attachment->detected_mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], $disposition);
    }

    private function save(HttpRequest $form, ?SpaceRequest $existing, RequestDraftService $drafts,
        RequestDocumentService $documents, RequestSubmissionService $submission, string $kind): RedirectResponse
    {
        $isSubmit = $form->input('intent') === 'submit';
        $isReservation = $form->input('reservation_form') === '1' || $kind === 'Reservation';
        $data = $form->validated();
        $data['intent'] = $form->input('intent');
        $uploaded = $form->only(['loi', 'floor_plan', 'supporting_documents']);
        $removeDocuments = Validator::make($form->all(), [
            'remove_documents' => ['sometimes', 'array'],
            'remove_documents.*' => ['integer', 'distinct'],
        ])->validate()['remove_documents'] ?? [];
        $hasFacilities = $isReservation
            ? count($data['facility_resource_ids'] ?? []) > 0
            : $kind === 'Facility';
        $hasEquipment = $isReservation
            ? (collect($data['items'] ?? [])->contains(fn ($quantity) => (int) $quantity >= 1)
                || collect($data['equipment_groups'] ?? [])->contains(fn ($quantity) => (int) $quantity >= 1))
            : $kind === 'Equipment';
        Validator::make($uploaded, [
            'loi' => [in_array($kind, ['Facility', 'Equipment', 'Reservation'], true) ? 'sometimes' : 'prohibited', 'file', 'max:51200', 'mimes:pdf'],
            'floor_plan' => [$kind === 'Facility' || ($isReservation && $hasFacilities) ? 'sometimes' : 'prohibited', 'file', 'max:51200', 'mimes:pdf'],
            'supporting_documents' => ['sometimes', 'array'],
            'supporting_documents.*' => ['file', 'max:51200', 'mimes:pdf'],
        ])->validate();
        if ($isSubmit) {
            $rules = ['title' => ['required', 'string', 'max:255'],
                'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
                'ends_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:starts_at']];
            if ($form->exists('start_date') || $form->exists('start_time')
                || $form->exists('end_date') || $form->exists('end_time')) {
                $rules += [
                    'start_date' => ['required', 'date_format:Y-m-d'],
                    'start_time' => ['required', 'date_format:H:i'],
                    'end_date' => ['required', 'date_format:Y-m-d'],
                    'end_time' => ['required', 'date_format:H:i'],
                ];
            }
            if ($kind === 'Facility' || ($isReservation && $hasFacilities)) {
                $rules += ['classification' => ['required', 'in:Academic,NonAcademic']];
                if (! $isReservation) {
                    $rules['facility_resource_id'] = ['required', 'integer'];
                }
                if (! $form->hasFile('loi') && ! $existing?->documents()->where('kind', 'loi')->whereNotNull('current_version_id')->exists()) {
                    throw ValidationException::withMessages(['loi' => 'Upload a Letter of Intent before submitting.']);
                }
            }
            if ($isReservation) {
                if (! $hasFacilities && ! $hasEquipment) {
                    throw ValidationException::withMessages(['reservation' => 'Select at least one facility or equipment item.']);
                }
            }
            if ($kind === 'Service') {
                $rules += ['service_resource_id' => SaveServiceDraftRequest::serviceResourceRule('required')];
            }
            if (in_array($kind, ['Facility', 'Equipment', 'Reservation'], true)) {
                if ($isReservation) {
                    $acknowledgements = ['advance_planning'];
                    if ($hasFacilities) {
                        $acknowledgements[] = 'letter_of_intent';
                    }
                    if ($hasEquipment) {
                        $acknowledgements[] = 'equipment_custody';
                    }
                    $acknowledgements[] = 'accountability';
                    if ($hasEquipment) {
                        $acknowledgements[] = 'return_reminder';
                    }
                } else {
                    $acknowledgements = ['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder'];
                }
                $rules += [
                    'policy_acknowledgements' => ['required', 'array', 'size:'.count($acknowledgements)],
                    'policy_acknowledgements.*' => ['required', 'string', 'distinct', Rule::in($acknowledgements)],
                ];
            }
            Validator::make($form->all(), $rules)->validate();
        }
        $key = (string) $form->input('submission_key', '');
        if ($isSubmit && ! preg_match('/^[a-f0-9-]{36}$/i', $key)) {
            throw ValidationException::withMessages(['request' => 'Reload the form and try submitting again.']);
        }
        $fingerprint = $this->fingerprint($form, $kind);
        if ($isSubmit) {
            $prior = IdempotencyKey::query()->where('actor_id', $form->user()->id)->where('key', $key)->first();
            if ($prior) {
                if ($prior->action !== 'request.submit' || $prior->request_hash !== $fingerprint
                    || ($existing && (int) $prior->request_id !== (int) $existing->id)) {
                    throw ValidationException::withMessages(['request' => 'This submission key was already used for different details.']);
                }

                return redirect()->route('requests.show', ['request' => $prior->request_id, 'from' => 'requests'])->with('status', 'Request already submitted.');
            }
        }
        $newPaths = [];
        try {
            $record = DB::transaction(function () use ($form, $existing, $drafts, $documents, $submission,
                $kind, $data, $isSubmit, $key, $fingerprint, $removeDocuments, &$newPaths) {
                $actor = $form->user();
                $record = $existing ? $drafts->update($actor, $existing, $data)
                    : match ($kind) {
                        'Reservation' => $drafts->createReservation($actor, $data),
                        'Facility' => $drafts->createFacility($actor, $data),
                        'Service' => $drafts->createService($actor, $data),
                        default => $drafts->createEquipment($actor, $data),
                    };
                foreach ($removeDocuments as $documentId) {
                    $documents->removeCurrent($record, $actor, (int) $documentId);
                }
                $documentKinds = match ($kind) {
                    'Reservation' => ['loi', 'floor_plan'],
                    'Facility' => ['loi', 'floor_plan'],
                    'Equipment' => ['loi'],
                    default => [],
                };
                foreach ($documentKinds as $documentKind) {
                    if ($form->hasFile($documentKind)) {
                        $documents->store($record, $actor, $documentKind, $form->file($documentKind), $newPaths);
                    }
                }
                foreach ((array) $form->file('supporting_documents', []) as $file) {
                    if ($file instanceof UploadedFile) {
                        $documents->store($record, $actor, 'supporting_'.substr((string) Str::uuid(), 0, 12), $file, $newPaths);
                    }
                }

                return $isSubmit ? $submission->submit($actor, $record, $key, $fingerprint) : $record;
            });
        } catch (\Throwable $exception) {
            $documents->cleanupNewFiles($newPaths);
            if ($isSubmit) {
                $prior = IdempotencyKey::query()->where('actor_id', $form->user()->id)->where('key', $key)->first();
                if ($prior && $prior->action === 'request.submit' && $prior->request_hash === $fingerprint
                    && (! $existing || (int) $prior->request_id === (int) $existing->id)) {
                    return redirect()->route('requests.show', ['request' => $prior->request_id, 'from' => 'requests'])->with('status', 'Request already submitted.');
                }
            }
            throw $exception;
        }

        return $isSubmit
            ? redirect()->route('requests.show', ['request' => $record, 'from' => 'requests'])->with('status', 'Request submitted for approval.')
            : redirect()->route('requests.edit', $record)->with('status', 'Request draft saved.');
    }

    private function fingerprint(HttpRequest $request, string $kind): string
    {
        $payload = $request->except(['_token', '_method', 'intent', 'submission_key', 'password']);
        foreach (['loi', 'floor_plan'] as $kindOfFile) {
            $file = $request->file($kindOfFile);
            if ($file?->isValid()) {
                $payload[$kindOfFile] = hash_file('sha256', $file->getRealPath());
            }
        }
        $payload['supporting_documents'] = collect((array) $request->file('supporting_documents', []))
            ->filter(fn ($file) => $file instanceof UploadedFile && $file->isValid())
            ->map(fn ($file) => hash_file('sha256', $file->getRealPath()))->values()->all();
        $sort = function (&$value) use (&$sort): void {
            if (! is_array($value)) {
                return;
            }
            ksort($value);
            foreach ($value as &$child) {
                $sort($child);
            }
        };
        $sort($payload);

        return hash('sha256', json_encode(['kind' => $kind, 'payload' => $payload], JSON_THROW_ON_ERROR));
    }

    public function destroy(HttpRequest $httpRequest, SpaceRequest $request, RequestDraftService $service): RedirectResponse
    {
        abort_unless($httpRequest->user()->can('delete', $request), 403);
        $service->deleteDraft($httpRequest->user(), $request);

        $destination = $httpRequest->input('return_to') === 'index' ? 'requests.index' : 'requests.drafts';

        return redirect()->route($destination)->with('status', 'Draft deleted.');
    }
}
