<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Academic Years</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">{{ $school->name }}</p>
        </div>
        <a href="/admin/academic-years/create" wire:navigate class="btn-primary inline-flex">
            + Add Year
        </a>
    </div>

    @if ($years->isEmpty())
        {{-- Empty state per Group G.2 --}}
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No academic years yet</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                Create your first academic year to get started. The system uses years to scope terms, marks, and report cards.
            </p>
            <a href="/admin/academic-years/create" wire:navigate class="btn-primary inline-flex">
                Create First Academic Year
            </a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <table class="min-w-full divide-y divide-tmerc-neutral-300">
                <thead class="bg-tmerc-neutral-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Label</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Start</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">End</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Terms</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tmerc-neutral-300 text-sm">
                    @foreach ($years as $year)
                        <tr class="hover:bg-tmerc-neutral-100/50">
                            <td class="px-4 py-3 font-medium text-tmerc-neutral-900">{{ $year->label }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">{{ $year->start_date->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">{{ $year->end_date->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">{{ $year->terms_count }}/3</td>
                            <td class="px-4 py-3">
                                @if ($year->is_current)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-tmerc-success/10 text-tmerc-success font-medium">Current</span>
                                @else
                                    <button wire:click="setCurrent({{ $year->id }})"
                                            class="text-xs text-tmerc-primary hover:underline">
                                        Set as current
                                    </button>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="/admin/academic-years/{{ $year->id }}/edit"
                                   wire:navigate
                                   class="text-tmerc-primary hover:underline text-xs mr-3">Edit</a>
                                @if ($confirmingDeleteId === $year->id)
                                    <button wire:click="delete" class="text-tmerc-danger font-semibold text-xs mr-2">Confirm</button>
                                    <button wire:click="cancelDelete" class="text-tmerc-neutral-500 text-xs">Cancel</button>
                                @else
                                    <button wire:click="confirmDelete({{ $year->id }})" class="text-tmerc-danger hover:underline text-xs">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $years->links() }}
        </div>
    @endif

    @include('livewire.partials.toast')
</div>
