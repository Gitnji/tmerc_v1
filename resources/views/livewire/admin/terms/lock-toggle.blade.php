<div class="inline-block" x-data="{}">
    @if (! $confirming)
        <button wire:click="startConfirm"
                class="text-xs font-medium {{ $term->is_locked ? 'text-tmerc-warning hover:underline' : 'text-tmerc-neutral-500 hover:text-tmerc-primary hover:underline' }}">
            {{ $term->is_locked ? 'Unlock' : 'Lock' }}
        </button>
    @endif

    {{-- Confirmation modal per Group E.2 --}}
    @if ($confirming)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
             x-data x-on:keydown.escape.window="$wire.cancel()">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">
                    {{ $term->is_locked ? 'Unlock' : 'Lock' }} “{{ $term->name }}”?
                </h3>
                <p class="text-sm text-tmerc-neutral-700 mb-4">
                    @if ($term->is_locked)
                        Unlocking allows teachers and form masters to edit marks, conduct, and remarks again.
                        Reports may need to be regenerated after marks change.
                    @else
                        Locking this term prevents any further mark, conduct, or remark changes.
                        Teachers will see a read-only banner. You can unlock again later if needed.
                    @endif
                </p>
                <div class="flex justify-end gap-3">
                    <button wire:click="cancel" class="btn-secondary">Cancel</button>
                    <button wire:click="toggle"
                        class="{{ $term->is_locked ? 'btn-primary' : 'btn-danger' }}">
                        {{ $term->is_locked ? 'Confirm Unlock' : 'Confirm Lock' }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
