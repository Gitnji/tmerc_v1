<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Subjects</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">
                {{ $school->name }} · Coefficients are set per-level in Phase 4b.
            </p>
        </div>
        <a href="/admin/subjects/create" wire:navigate class="btn-primary inline-flex">+ Add Subject</a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4">
        <input type="text" wire:model.live.debounce.300ms="search"
            class="form-input-base max-w-md"
            placeholder="Search by name or code…" />
    </div>

    @if ($subjects->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">
                @if ($search) No subjects match "{{ $search }}" @else No subjects yet @endif
            </h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                Create subjects, then attach them to levels with a coefficient (e.g. Math = coef 3 in Forms 1–3, coef 5 in Forms 4–U6).
            </p>
            <a href="/admin/subjects/create" wire:navigate class="btn-primary inline-flex">Add Subject</a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
                <thead class="bg-tmerc-neutral-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Code</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Attached to Levels</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tmerc-neutral-300">
                    @foreach ($subjects as $subject)
                        <tr class="hover:bg-tmerc-neutral-100/50">
                            <td class="px-4 py-3 font-medium text-tmerc-neutral-900">{{ $subject->name }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">
                                @if ($subject->code)
                                    <code class="text-xs bg-tmerc-neutral-100 px-1.5 py-0.5 rounded">{{ $subject->code }}</code>
                                @else
                                    <span class="text-tmerc-neutral-300 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">{{ $subject->levels_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="/admin/subjects/{{ $subject->id }}/edit" wire:navigate
                                   class="text-tmerc-primary hover:underline text-xs mr-3">Edit</a>
                                @if ($confirmingDeleteId === $subject->id)
                                    <button wire:click="delete" class="text-tmerc-danger font-semibold text-xs mr-2">Confirm</button>
                                    <button wire:click="cancelDelete" class="text-tmerc-neutral-500 text-xs">Cancel</button>
                                @else
                                    <button wire:click="confirmDelete({{ $subject->id }})" class="text-tmerc-danger hover:underline text-xs">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $subjects->links() }}</div>
    @endif

    @include('livewire.partials.toast')
</div>
