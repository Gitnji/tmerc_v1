<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Students</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">{{ $school->name }} · {{ $students->total() }} total</p>
        </div>
        <div class="flex gap-2">
            <a href="/admin/students/bulk-import" wire:navigate class="btn-secondary inline-flex">Bulk Import</a>
            <a href="/admin/students/create" wire:navigate class="btn-primary inline-flex">+ Add Student</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" wire:model.live.debounce.300ms="search"
            class="form-input-base"
            placeholder="Search by name or matricule…" />

        <select wire:model.live="class_section_id" class="form-input-base">
            <option value="">All classes</option>
            @foreach ($sections as $s)
                <option value="{{ $s->id }}">{{ $s->level->name }} — {{ $s->name }}</option>
            @endforeach
        </select>
    </div>

    @if ($students->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">
                @if ($search || $class_section_id) No students match the current filter @else No students yet @endif
            </h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                @if (! $search && ! $class_section_id)
                    Add students one by one or use the bulk CSV importer.
                @endif
            </p>
            @if (! $search && ! $class_section_id)
                <div class="flex justify-center gap-3">
                    <a href="/admin/students/bulk-import" wire:navigate class="btn-secondary inline-flex">Bulk Import CSV</a>
                    <a href="/admin/students/create" wire:navigate class="btn-primary inline-flex">Add Student</a>
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
                <thead class="bg-tmerc-neutral-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Matricule</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Class</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Gender</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tmerc-neutral-300">
                    @foreach ($students as $student)
                        <tr class="hover:bg-tmerc-neutral-100/50">
                            <td class="px-4 py-3 text-xs">
                                <code class="bg-tmerc-neutral-100 px-1.5 py-0.5 rounded">{{ $student->matricule }}</code>
                            </td>
                            <td class="px-4 py-3 font-medium text-tmerc-neutral-900">{{ $student->fullName() }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700 text-xs">
                                {{ $student->classSection->level->name }} — {{ $student->classSection->name }}
                            </td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">{{ $student->genderLabel() }}</td>
                            <td class="px-4 py-3">
                                @if ($student->is_active)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-tmerc-success/10 text-tmerc-success font-medium">Active</span>
                                @else
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-tmerc-neutral-100 text-tmerc-neutral-500">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="/admin/students/{{ $student->id }}/edit" wire:navigate
                                   class="text-tmerc-primary hover:underline text-xs mr-3">Edit</a>
                                @if ($confirmingDeleteId === $student->id)
                                    <button wire:click="delete" class="text-tmerc-danger font-semibold text-xs mr-2">Confirm</button>
                                    <button wire:click="cancelDelete" class="text-tmerc-neutral-500 text-xs">Cancel</button>
                                @else
                                    <button wire:click="confirmDelete({{ $student->id }})" class="text-tmerc-danger hover:underline text-xs">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $students->links() }}</div>
    @endif

    @include('livewire.partials.toast')
</div>
