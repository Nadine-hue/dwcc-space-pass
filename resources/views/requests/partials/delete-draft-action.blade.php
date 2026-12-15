@can('delete', $draft)
    <button class="sp-button sp-button-danger" type="button" data-draft-delete-open data-dialog-id="draft-delete-{{ $draft->id }}" aria-label="Delete draft {{ $draft->public_reference }}">
        Delete Draft
    </button>
    <dialog id="draft-delete-{{ $draft->id }}" class="sp-confirm-dialog" aria-labelledby="draft-delete-title-{{ $draft->id }}">
        <h3 id="draft-delete-title-{{ $draft->id }}">Delete this draft?</h3>
        <p>This will permanently delete your draft and its saved information. This action cannot be undone.</p>
        @if($draft->linkedChild)<p>Its linked equipment selections will also be deleted.</p>@endif
        <form method="POST" action="{{ route('requests.destroy', $draft) }}">
            @csrf @method('DELETE')
            <input type="hidden" name="return_to" value="{{ $returnTo ?? 'drafts' }}">
            <div class="sp-inline-actions">
                <button type="button" class="sp-button sp-button-secondary" data-draft-delete-close>Keep Draft</button>
                <button type="submit" class="sp-button sp-button-danger">Delete Draft</button>
            </div>
        </form>
    </dialog>
@endcan
