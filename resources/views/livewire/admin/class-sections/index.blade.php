<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Class Sections</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">{{ $school->name }}</p>
        </div>
        @if ($levels->isNotEmpty())
            <a href="/admin/class-sections/create" wire:navigate class="btn-primary inline-flex">+ Add Section</a>
        @endif
    </div>

    @if ($levels->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No levels configured</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                Class sections belong to levels. Configure your levels first.
            </p>
            <a href="/admin/levels" wire:navigate class="btn-primary inline-flex">Configure Levels</a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4">
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Filter by Level</label>
            <select wire:model.live="level_id" class="form-input-base max-w-xs">
                <option value="">All levels</option>
                @foreach ($levels as $l)
                    <option value="{{ $l->id }}">{{ $l->name }}</option>
                @endforeach
            </select>
        </div>

        @if ($sections->isEmpty())
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-8 text-center">
                <p class="text-sm text-tmerc-neutral-500 mb-4">No class sections yet for this filter.</p>
                <a href="/admin/class-sections/create" wire:navigate class="btn-primary inline-flex">Add Section</a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
                <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
                    <thead class="bg-tmerc-neutral-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Level</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Section</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Form Master</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Exam Center</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Students</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-tmerc-neutral-300">
                        @foreach ($sections as $section)
                            <tr class="hover:bg-tmerc-neutral-100/50">
                                <td class="px-4 py-3 text-tmerc-neutral-700">{{ $section->level->name }}</td>
                                <td class="px-4 py-3 font-medium text-tmerc-neutral-900">{{ $section->name }}</td>
                                <td class="px-4 py-3 text-tmerc-neutral-700 text-xs">
                                    {{ $section->formMaster?->name ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-tmerc-neutral-700 text-xs">{{ $section->exam_center ?? '—' }}</td>
                                <td class="px-4 py-3 text-tmerc-neutral-700">{{ $section->students_count }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="/admin/class-sections/{{ $section->id }}/edit" wire:navigate
                                       class="text-tmerc-primary hover:underline text-xs mr-3">Edit</a>
                                    @if ($confirmingDeleteId === $section->id)
                                        <button wire:click="delete" class="text-tmerc-danger font-semibold text-xs mr-2">Confirm</button>
                                        <button wire:click="cancelDelete" class="text-tmerc-neutral-500 text-xs">Cancel</button>
                                    @else
                                        <button wire:click="confirmDelete({{ $section->id }})" class="text-tmerc-danger hover:underline text-xs">Delete</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $sections->links() }}</div>
        @endif
    @endif

    @include('livewire.partials.toast')
</div>
