<div>
    <div class="mb-6">
        <a href="/admin/class-sections" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Class Sections
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">
            {{ $sectionId ? 'Edit Class Section' : 'New Class Section' }}
        </h1>
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-5 max-w-xl">
        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                Level <span class="text-tmerc-danger">*</span>
            </label>
            <select wire:model="level_id"
                class="form-input-base @error('level_id') border-tmerc-danger @enderror">
                <option value="">Select level…</option>
                @foreach ($levels as $l)
                    <option value="{{ $l->id }}">{{ $l->name }}</option>
                @endforeach
            </select>
            @error('level_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
        </div>

        <x-ui.input
            label="Section Name" name="name" wire:model="name"
            :error="$errors->first('name')" :required="true"
            placeholder='e.g. "A", "Commercial A", "Science"'
            hint="Combined with the level name as e.g. 'Form 3 — Commercial A'." />

        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                Form Master
            </label>
            <select wire:model="form_master_id" class="form-input-base">
                <option value="">— No form master —</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->email }})</option>
                @endforeach
            </select>
            @error('form_master_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-tmerc-neutral-500">
                The form master enters conduct records and pastoral remarks for this section.
                @if ($teachers->isEmpty())
                    <span class="text-tmerc-warning">No teacher accounts yet — they're added in Phase 5.</span>
                @endif
            </p>
        </div>

        <x-ui.input
            label="Exam Center" name="exam_center" wire:model="exam_center"
            :error="$errors->first('exam_center')"
            placeholder="e.g. NITOP 3"
            hint="Cameroon GCE/sequence exam center for this section. Optional." />

        <div class="flex justify-end gap-3 pt-4 border-t border-tmerc-neutral-300">
            <a href="/admin/class-sections" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">{{ $sectionId ? 'Save' : 'Create' }}</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>
</div>
