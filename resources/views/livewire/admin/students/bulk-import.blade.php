<div>
    <div class="mb-6">
        <a href="/admin/students" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Students
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">Bulk Import Students</h1>
        <p class="text-sm text-tmerc-neutral-500 mt-1">
            Upload a CSV with student records. Required columns:
            <code class="bg-tmerc-neutral-100 px-1.5 py-0.5 rounded text-xs">matricule, first_name, last_name, gender</code>.
            Optional: date_of_birth, place_of_birth, parent_name, parent_phone, parent_email.
        </p>
    </div>

    <form wire:submit="parse" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-5 max-w-2xl mb-6">

        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                Target Class Section <span class="text-tmerc-danger">*</span>
            </label>
            <select wire:model="class_section_id"
                class="form-input-base @error('class_section_id') border-tmerc-danger @enderror">
                <option value="">Select section…</option>
                @foreach ($sections as $s)
                    <option value="{{ $s->id }}">{{ $s->level->name }} — {{ $s->name }}</option>
                @endforeach
            </select>
            @error('class_section_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                CSV File <span class="text-tmerc-danger">*</span>
            </label>
            <input type="file" wire:model="csv_file" accept=".csv,text/csv,text/plain"
                class="block text-sm text-tmerc-neutral-700 file:mr-3 file:py-2 file:px-4 file:rounded file:border-0 file:bg-tmerc-primary file:text-white file:hover:bg-tmerc-primary-hover" />
            @error('csv_file') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-tmerc-neutral-500">Max 5MB.</p>
        </div>

        <label class="flex items-start gap-2 text-sm text-tmerc-neutral-700">
            <input type="checkbox" wire:model="dry_run"
                   class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary mt-0.5">
            <span>
                <span class="font-medium">Dry run (preview only)</span>
                <span class="block text-xs text-tmerc-neutral-500">
                    Recommended on first attempt. Disable to actually create student records on commit.
                </span>
            </span>
        </label>

        <div class="flex justify-end gap-3 pt-4 border-t border-tmerc-neutral-300">
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="parse">
                <span wire:loading.remove wire:target="parse">Parse CSV</span>
                <span wire:loading wire:target="parse">Parsing…</span>
            </x-ui.button>
        </div>
    </form>

    @if ($hasParsed)
        @php
            $validCount = collect($preview)->where('is_valid', true)->count();
            $invalidCount = count($preview) - $validCount;
        @endphp

        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <div class="px-4 py-3 bg-tmerc-neutral-100 border-b border-tmerc-neutral-300 flex items-center justify-between">
                <div class="text-sm">
                    <span class="font-semibold text-tmerc-neutral-900">{{ count($preview) }} rows parsed</span>
                    <span class="ml-3 text-tmerc-success">✓ {{ $validCount }} valid</span>
                    @if ($invalidCount > 0)
                        <span class="ml-3 text-tmerc-danger">✗ {{ $invalidCount }} invalid</span>
                    @endif
                </div>
                <div class="flex gap-2">
                    <button wire:click="reset_" class="text-xs text-tmerc-neutral-500 hover:text-tmerc-primary">Reset</button>
                    @if ($validCount > 0 && ! $dry_run)
                        <button wire:click="commit" class="btn-primary text-xs"
                                wire:confirm="Import {{ $validCount }} valid student(s)? Invalid rows will be skipped.">
                            Commit {{ $validCount }} valid rows
                        </button>
                    @elseif ($dry_run)
                        <span class="text-xs text-tmerc-neutral-500 italic">Disable dry-run above to commit.</span>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-tmerc-neutral-300 text-xs">
                    <thead class="bg-tmerc-neutral-100">
                        <tr>
                            <th class="px-3 py-2 text-left">Row</th>
                            <th class="px-3 py-2 text-left">Matricule</th>
                            <th class="px-3 py-2 text-left">Name</th>
                            <th class="px-3 py-2 text-left">Gender</th>
                            <th class="px-3 py-2 text-left">Status / Errors</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-tmerc-neutral-300">
                        @foreach ($preview as $row)
                            <tr class="{{ $row['is_valid'] ? '' : 'bg-red-50' }}">
                                <td class="px-3 py-2 text-tmerc-neutral-500">{{ $row['row_num'] }}</td>
                                <td class="px-3 py-2"><code>{{ $row['data']['matricule'] ?? '—' }}</code></td>
                                <td class="px-3 py-2">{{ ($row['data']['last_name'] ?? '') }} {{ ($row['data']['first_name'] ?? '') }}</td>
                                <td class="px-3 py-2">{{ $row['data']['gender'] ?? '—' }}</td>
                                <td class="px-3 py-2">
                                    @if ($row['is_valid'])
                                        <span class="text-tmerc-success">✓ Valid</span>
                                    @else
                                        <span class="text-tmerc-danger">{{ implode(' · ', $row['errors']) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @include('livewire.partials.toast')
</div>
