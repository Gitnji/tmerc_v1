<div>
    <div class="mb-6">
        <a href="/admin/academic-years" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Academic Years
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">
            {{ $yearId ? 'Edit Academic Year' : 'New Academic Year' }}
        </h1>
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-5 max-w-xl">

        <x-ui.input
            label="Label" name="label" wire:model="label"
            :error="$errors->first('label')" :required="true"
            placeholder="e.g. 2025/2026"
            hint="Format: YYYY/YYYY (academic years span two calendar years)." />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Start Date" name="start_date" type="date"
                wire:model="start_date"
                :error="$errors->first('start_date')" :required="true" />

            <x-ui.input
                label="End Date" name="end_date" type="date"
                wire:model="end_date"
                :error="$errors->first('end_date')" :required="true" />
        </div>

        <label class="flex items-start gap-2 text-sm text-tmerc-neutral-700">
            <input type="checkbox" wire:model="is_current"
                   class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary mt-0.5">
            <span>
                <span class="font-medium">Set as current academic year</span>
                <span class="block text-xs text-tmerc-neutral-500">
                    Setting this year as current will automatically un-mark any other current year.
                </span>
            </span>
        </label>

        <div class="flex justify-end gap-3 pt-4 border-t border-tmerc-neutral-300">
            <a href="/admin/academic-years" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">{{ $yearId ? 'Save Changes' : 'Create Year' }}</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>
</div>
