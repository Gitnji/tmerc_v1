<div>
    <div class="mb-6">
        <a href="/admin/subjects" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Subjects
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">
            {{ $subjectId ? 'Edit Subject' : 'New Subject' }}
        </h1>
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-5 max-w-md">
        <x-ui.input
            label="Subject Name" name="name" wire:model="name"
            :error="$errors->first('name')" :required="true"
            placeholder="e.g. Mathematics, Business Mathematics" />

        <x-ui.input
            label="Subject Code" name="code" wire:model="code"
            :error="$errors->first('code')"
            placeholder="e.g. MATH, 8120"
            hint="Optional. Often the GCE subject code; printed on the report card next to the subject name." />

        @if (! $subjectId)
            <div class="alert bg-blue-50 border-blue-200 text-blue-800 text-xs">
                <strong>Next step:</strong> after creating this subject, attach it to one or more levels
                via Levels → [Level] → Subjects to set its coefficient. Available in Phase 4b.
            </div>
        @endif

        <div class="flex justify-end gap-3 pt-4 border-t border-tmerc-neutral-300">
            <a href="/admin/subjects" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">{{ $subjectId ? 'Save' : 'Create' }}</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>
</div>
