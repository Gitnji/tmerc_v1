<div>
    <div class="mb-6">
        <a href="/admin/levels" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">← Back to Levels</a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">{{ $levelId ? 'Edit Level' : 'New Level' }}</h1>
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-5 max-w-md">
        <x-ui.input
            label="Name" name="name" wire:model="name"
            :error="$errors->first('name')" :required="true"
            placeholder="e.g. Form 3" />

        <x-ui.input
            label="Display Order" name="display_order" type="number"
            wire:model="display_order" min="1" max="99"
            :error="$errors->first('display_order')" :required="true"
            hint="Lower numbers appear first. Form 1 = 1, Upper Sixth = 7." />

        <div class="flex justify-end gap-3 pt-4 border-t border-tmerc-neutral-300">
            <a href="/admin/levels" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">{{ $levelId ? 'Save' : 'Create' }}</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>
</div>
