<x-layouts.app title="Equipment Collections and Categories">
    @include('components.office-management-tabs', ['kind' => 'Equipment'])
    <div class="sp-content-heading sp-catalog-page-heading">
        <div>
            <p class="sp-eyebrow">{{ $office->name }}</p>
            <h2>Equipment Collections and Categories</h2>
            <p class="sp-lede">Manage this office's database-backed inventory catalog.</p>
        </div>
        <div class="sp-catalog-header-actions">
            <button class="sp-button sp-button-primary" type="button" data-catalog-dialog-open>+ New Collection</button>
            <a class="sp-button sp-button-secondary" href="{{ route('resources.index', ['kind' => 'Equipment']) }}">Back to equipment</a>
        </div>
    </div>

    @if(session('status'))
        <div class="sp-alert sp-alert-success" role="status">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="sp-alert sp-alert-error" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <dialog
        class="sp-confirm-dialog sp-catalog-dialog"
        data-catalog-dialog
        data-reopen-on-error="{{ $errors->any() && old('catalog_form') === 'collection_create' ? 'true' : 'false' }}"
        aria-labelledby="catalog-dialog-title"
    >
        <form method="POST" action="{{ route('resources.collections.store') }}" class="sp-form" data-catalog-create-form>
            @csrf
            <input type="hidden" name="catalog_form" value="collection_create">
            <p class="sp-eyebrow">New catalog entry</p>
            <h2 id="catalog-dialog-title">Create Collection</h2>
            <p class="sp-catalog-dialog-copy">Collections are scoped to your assigned office.</p>
            <label>
                Collection name
                <input name="name" maxlength="150" value="{{ old('name') }}" required>
            </label>
            <label>
                Description
                <input name="description" maxlength="5000" value="{{ old('description') }}">
            </label>
            <div class="sp-dialog-actions">
                <button class="sp-button sp-button-secondary" type="button" data-catalog-dialog-close>Cancel</button>
                <button class="sp-button sp-button-primary" type="submit">Create Collection</button>
            </div>
        </form>
    </dialog>

    @forelse($collections as $collection)
        @php
            $collectionItemCount = $collection->categories->sum(fn ($category) => $category->resources->count());
        @endphp
        <details class="sp-card sp-catalog-collection">
            <summary class="sp-catalog-summary">
                <span class="sp-catalog-summary-copy">
                    <span class="sp-catalog-summary-title">{{ $collection->name }}</span>
                    <span class="sp-catalog-summary-description">{{ $collection->description ?: 'No description added.' }}</span>
                </span>
                <span class="sp-catalog-summary-meta">
                    <span class="sp-badge">{{ $collectionItemCount }} {{ $collectionItemCount === 1 ? 'item' : 'items' }}</span>
                    <svg class="sp-catalog-chevron" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="m5 7.5 5 5 5-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                    </svg>
                </span>
            </summary>

            <div class="sp-catalog-body">
                <form method="POST" action="{{ route('resources.collections.update', $collection) }}" class="sp-form sp-catalog-update-form">
                    @csrf
                    @method('PUT')
                    <label>
                        Collection name
                        <input name="name" maxlength="150" value="{{ $collection->name }}" required>
                    </label>
                    <label>
                        Description
                        <input name="description" maxlength="5000" value="{{ $collection->description }}">
                    </label>
                    <div class="sp-catalog-update-actions">
                        <button class="sp-button sp-button-secondary" type="submit">Update Collection</button>
                    </div>
                </form>

                <div class="sp-table-wrap sp-catalog-table-wrap">
                    <table class="sp-table sp-catalog-table">
                        <thead>
                            <tr>
                                <th scope="col">Category</th>
                                <th class="sp-catalog-count-column" scope="col">Equipment items</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($collection->categories as $category)
                                @php
                                    $categoryItemCount = $category->resources->count();
                                @endphp
                                <tr data-catalog-category-row>
                                    <td>
                                        <span class="sp-catalog-category-name" data-category-display>{{ $category->name }}</span>
                                        <span class="sp-badge">{{ $category->active ? 'Active' : 'Inactive' }}</span>
                                        <form
                                            method="POST"
                                            action="{{ route('resources.categories.update', $category) }}"
                                            class="sp-catalog-inline-form"
                                            id="category-edit-form-{{ $category->id }}"
                                            data-category-edit-form
                                            hidden
                                        >
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="collection_id" value="{{ $collection->id }}">
                                            <label class="sr-only" for="category-{{ $category->id }}">Category name</label>
                                            <input id="category-{{ $category->id }}" name="name" maxlength="150" value="{{ $category->name }}" required>
                                            <button class="sp-button sp-button-primary" type="submit">Save</button>
                                            <button class="sp-button sp-button-secondary" type="button" data-category-cancel>Cancel</button>
                                        </form>
                                    </td>
                                    <td class="sp-catalog-count-column">
                                        <span class="sp-badge">{{ $categoryItemCount }} {{ $categoryItemCount === 1 ? 'item' : 'items' }}</span>
                                    </td>
                                    <td>
                                        <div class="sp-catalog-row-actions">
                                            <form method="POST" action="{{ route('resources.categories.toggle', $category) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="sp-catalog-text-action" type="submit">{{ $category->active ? 'Deactivate' : 'Activate' }}</button>
                                            </form>
                                            <button
                                                class="sp-catalog-text-action"
                                                type="button"
                                                data-category-edit
                                                aria-controls="category-edit-form-{{ $category->id }}"
                                                aria-expanded="false"
                                            >
                                                <svg viewBox="0 0 20 20" aria-hidden="true">
                                                    <path d="m13.7 3.3 3 3M4 16l3.6-.7L16 6.9a2.1 2.1 0 0 0-3-3l-8.4 8.4L4 16Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                                </svg>
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('resources.categories.destroy', $category) }}" data-password-confirm-form data-category-delete>
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="sp-catalog-text-action sp-catalog-delete-action"
                                                    type="button"
                                                    data-open-password-confirm
                                                    data-prompt="Delete category {{ $category->name }}?"
                                                >
                                                    <svg viewBox="0 0 20 20" aria-hidden="true">
                                                        <path d="M4.5 6h11m-9.5 0 .6 10h7.8L15 6M8 6V4h4v2m-3 3v4m2-4v4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="sp-catalog-empty-row">No categories in this collection.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="sp-catalog-footer">
                    <form method="POST" action="{{ route('resources.categories.store') }}" class="sp-catalog-category-form">
                        @csrf
                        <input type="hidden" name="collection_id" value="{{ $collection->id }}">
                        <label>
                            New category
                            <input name="name" maxlength="150" placeholder="Category name" required>
                        </label>
                        <button class="sp-button sp-button-primary" type="submit">Create Category</button>
                    </form>

                    <form method="POST" action="{{ route('resources.collections.destroy', $collection) }}" class="sp-catalog-delete-form" data-password-confirm-form>
                        @csrf
                        @method('DELETE')
                        <button
                            class="sp-button sp-button-danger-outline"
                            type="button"
                            data-open-password-confirm
                            data-prompt="Delete collection {{ $collection->name }}? This collection contains {{ $collectionItemCount }} {{ $collectionItemCount === 1 ? 'item' : 'items' }}."
                        >
                            Delete Collection
                        </button>
                    </form>
                </div>
            </div>
        </details>
    @empty
        <section class="sp-card sp-catalog-empty">
            <h3>No collections yet</h3>
            <p>Create a collection to start organizing this office's equipment categories.</p>
            <button class="sp-button sp-button-primary" type="button" data-catalog-dialog-open>+ New Collection</button>
        </section>
    @endforelse

    <dialog class="sp-confirm-dialog" data-password-confirm-dialog>
        <form method="POST" data-password-confirm-dialog-form>
            @csrf
            <h2 data-password-confirm-title>Confirm action</h2>
            <p>Enter your current password to continue.</p>
            <label>Current password<input type="password" name="password" autocomplete="current-password" required></label>
            <div class="sp-inline-actions">
                <button class="sp-button sp-button-secondary" type="button" data-close-password-confirm>Cancel</button>
                <button class="sp-button sp-button-primary" type="submit">Confirm deletion</button>
            </div>
        </form>
    </dialog>
</x-layouts.app>
