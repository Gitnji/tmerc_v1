<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Terms</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">{{ $school->name }}</p>
        </div>
        @if ($years->isNotEmpty())
            <a href="/admin/terms/create?year={{ $academic_year_id }}" wire:navigate class="btn-primary inline-flex">
                + Add Term
            </a>
        @endif
    </div>

    @if ($years->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No academic year yet</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                Terms belong to academic years. Create an academic year first.
            </p>
            <a href="/admin/academic-years/create" wire:navigate class="btn-primary inline-flex">
                Create Academic Year
            </a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4">
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                Academic Year
            </label>
            <select wire:model.live="academic_year_id" class="form-input-base max-w-xs">
                @foreach ($years as $y)
                    <option value="{{ $y->id }}">
                        {{ $y->label }} {{ $y->is_current ? '(current)' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        @if ($terms->isEmpty())
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-8 text-center">
                <p class="text-sm text-tmerc-neutral-500 mb-4">No terms in this academic year yet.</p>
                <a href="/admin/terms/create?year={{ $academic_year_id }}" wire:navigate class="btn-primary inline-flex">
                    Add Term
                </a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
                <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
                    <thead class="bg-tmerc-neutral-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Dates</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Sequences</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-tmerc-neutral-300">
                        @foreach ($terms as $term)
                            <tr class="hover:bg-tmerc-neutral-100/50">
                                <td class="px-4 py-3 font-medium text-tmerc-neutral-900">{{ $term->term_number }}</td>
                                <td class="px-4 py-3 text-tmerc-neutral-900">{{ $term->name }}</td>
                                <td class="px-4 py-3 text-tmerc-neutral-700 text-xs">
                                    {{ $term->start_date->format('d M Y') }} → {{ $term->end_date->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3 text-xs text-tmerc-neutral-500">
                                    {{ $term->sequenceLabel() }} + {{ $term->examinationLabel() }}
                                </td>
                                <td class="px-4 py-3">
                                    @if ($term->is_locked)
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-tmerc-warning/20 text-yellow-800 font-medium">
                                            🔒 Locked by {{ $term->lockedBy?->name ?? '—' }}
                                        </span>
                                    @else
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-tmerc-success/10 text-tmerc-success font-medium">
                                            Open
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <livewire:admin.terms.lock-toggle :term="$term" :key="'lock-'.$term->id" />
                                    <a href="/admin/terms/{{ $term->id }}/edit" wire:navigate
                                       class="text-tmerc-primary hover:underline text-xs ml-3">Edit</a>
                                    @if ($confirmingDeleteId === $term->id)
                                        <button wire:click="delete" class="text-tmerc-danger font-semibold text-xs ml-2">Confirm</button>
                                        <button wire:click="cancelDelete" class="text-tmerc-neutral-500 text-xs ml-1">Cancel</button>
                                    @else
                                        <button wire:click="confirmDelete({{ $term->id }})" class="text-tmerc-danger hover:underline text-xs ml-3">Delete</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    @include('livewire.partials.toast')
</div>
