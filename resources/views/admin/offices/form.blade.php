<x-layouts.app :title="$office->exists ? 'Edit Office' : 'Add Office'">
    <div class="sp-content-heading">
        <div><p class="sp-eyebrow">Office Management</p><h2>{{ $office->exists ? 'Edit Office' : 'Add Office' }}</h2></div>
        <a class="sp-button sp-button-secondary" href="{{ route('admin.offices.index') }}">Back to offices</a>
    </div>

    @if($errors->any())
        <div class="sp-alert sp-alert-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <x-card title="Office details">
        <form method="POST" action="{{ $office->exists ? route('admin.offices.update', $office) : route('admin.offices.store') }}" class="sp-form">
            @csrf
            @if($office->exists) @method('PUT') @endif
            <label>Office name<input name="name" value="{{ old('name', $office->name) }}" maxlength="150" required></label>

            @if($fixedParent)
                <div class="sp-form-assignment-field">
                    <span class="sp-form-field-label">Relationship</span>
                    <p class="sp-form-readonly">{{ $office->parentOffice?->name ? 'Under '.$office->parentOffice->name : 'Independent office' }}</p>
                </div>
                @if($office->parent_office_id)
                    <input type="hidden" name="parent_office_id" value="{{ $office->parent_office_id }}">
                @endif
            @else
                <label>Parent office
                    <select name="parent_office_id">
                        <option value="">Independent office</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" @selected(old('parent_office_id', $office->parent_office_id)==$parent->id)>{{ $parent->name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif

            @if($office->exists && $office->managerRole)
                <p class="sp-help">Assigned approval role: {{ $office->managerRole->name }}. Its authority is not changed here.</p>
            @endif
            <x-button type="submit">{{ $office->exists ? 'Save Office' : 'Add Office' }}</x-button>
        </form>
    </x-card>
</x-layouts.app>
