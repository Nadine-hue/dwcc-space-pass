<x-layouts.app :title="$department->exists ? 'Edit school' : 'Add school'">
    <div class="sp-content-heading"><div><p class="sp-eyebrow">School Management</p><h2>{{ $department->exists ? 'Edit school' : 'Add school' }}</h2></div><a class="sp-button sp-button-secondary" href="{{ route('admin.departments.index') }}">Back to School Management</a></div>
    @if($errors->any())<div class="sp-alert sp-alert-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <x-card title="School details"><form method="POST" action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}" class="sp-form">
        @csrf @if($department->exists) @method('PUT') @endif
        <label>School name<input name="name" value="{{ old('name', $department->name) }}" maxlength="150" required></label>
        <label>School code<input name="code" value="{{ old('code', $department->code) }}" maxlength="50" required></label>
        <div class="sp-inline-actions"><x-button type="submit">{{ $department->exists ? 'Save school' : 'Add school' }}</x-button><a class="sp-button sp-button-secondary" href="{{ route('admin.departments.index') }}">Cancel</a></div>
    </form></x-card>
</x-layouts.app>
