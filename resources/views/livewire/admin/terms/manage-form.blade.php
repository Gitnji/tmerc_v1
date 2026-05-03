<div>
    <div class="mb-6">
        <a href="/admin/terms?year={{ $academic_year_id }}" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Terms
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">
            {{ $termId ? 'Edit Term' : 'New Term' }}
        </h1>
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-5 max-w-xl">

        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                Academic Year <span class="text-tmerc-danger">*</span>
            </label>
            <select wire:model="academic_year_id"
                class="form-input-base @error('academic_year_id') border-tmerc-danger @enderror">
                <option value="">Select academic year…</option>
                @foreach ($years as $y)
                    <option value="{{ $y->id }}">{{ $y->label }} {{ $y->is_current ? '(current)' : '' }}</option>
                @endforeach
            </select>
            @error('academic_year_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                    Term Number <span class="text-tmerc-danger">*</span>
                </label>
                <select wire:model="term_number"
                    class="form-input-base @error('term_number') border-tmerc-danger @enderror">
                    <option value="">Select…</option>
                    <option value="1">1 — First Term</option>
                    <option value="2">2 — Second Term</option>
                    <option value="3">3 — Third Term</option>
                </select>
                @error('term_number') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
            </div>

            <x-ui.input
                label="Display Name" name="name" wire:model="name"
                :error="$errors->first('name')" :required="true"
                placeholder="e.g. First Term" />
        </div>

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

        <div class="flex justify-end gap-3 pt-4 border-t border-tmerc-neutral-300">
            <a href="/admin/terms?year={{ $academic_year_id }}" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">{{ $termId ? 'Save Changes' : 'Create Term' }}</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>
</div>
