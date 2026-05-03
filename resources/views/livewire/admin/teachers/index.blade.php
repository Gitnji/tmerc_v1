<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Teachers</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">{{ $school->name }} · {{ $teachers->total() }} total</p>
        </div>
        <a href="/admin/teachers/create" wire:navigate class="btn-primary inline-flex">+ Add Teacher</a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" wire:model.live.debounce.300ms="search"
            class="form-input-base"
            placeholder="Search by name, email, or employee ID…" />

        <select wire:model.live="status" class="form-input-base">
            <option value="active">Active only</option>
            <option value="inactive">Inactive only</option>
            <option value="all">All</option>
        </select>
    </div>

    @if ($teachers->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">
                @if ($search || $status !== 'active') No teachers match the current filter @else No teachers yet @endif
            </h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                Each teacher you add will get a login account and can later be assigned to (class × subject) combinations.
            </p>
            @if (! $search)
                <a href="/admin/teachers/create" wire:navigate class="btn-primary inline-flex">Add Teacher</a>
            @endif
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
                <thead class="bg-tmerc-neutral-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Employee ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Specialty</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Assignments</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tmerc-neutral-300">
                    @foreach ($teachers as $teacher)
                        <tr class="hover:bg-tmerc-neutral-100/50">
                            <td class="px-4 py-3 text-xs">
                                <code class="bg-tmerc-neutral-100 px-1.5 py-0.5 rounded">{{ $teacher->employee_id }}</code>
                            </td>
                            <td class="px-4 py-3 font-medium text-tmerc-neutral-900">{{ $teacher->name() }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">{{ $teacher->email() }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700 text-xs">{{ $teacher->specialty ?: '—' }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">{{ $teacher->assignments_count }}</td>
                            <td class="px-4 py-3">
                                @if ($teacher->is_active)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-tmerc-success/10 text-tmerc-success font-medium">Active</span>
                                @else
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-tmerc-neutral-100 text-tmerc-neutral-500">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="/admin/teachers/{{ $teacher->id }}/edit" wire:navigate
                                   class="text-tmerc-primary hover:underline text-xs mr-3">Edit</a>
                                <button wire:click="toggleActive({{ $teacher->id }})"
                                        wire:confirm="{{ $teacher->is_active ? 'Deactivate' : 'Reactivate' }} {{ $teacher->name() }}?"
                                        class="text-tmerc-warning hover:underline text-xs mr-3">
                                    {{ $teacher->is_active ? 'Deactivate' : 'Reactivate' }}
                                </button>
                                @if ($confirmingDeleteId === $teacher->id)
                                    <button wire:click="delete" class="text-tmerc-danger font-semibold text-xs mr-2">Confirm</button>
                                    <button wire:click="cancelDelete" class="text-tmerc-neutral-500 text-xs">Cancel</button>
                                @else
                                    <button wire:click="confirmDelete({{ $teacher->id }})" class="text-tmerc-danger hover:underline text-xs">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $teachers->links() }}</div>
    @endif

    @include('livewire.partials.toast')
</div>
