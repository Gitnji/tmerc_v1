<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Levels</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">{{ $school->name }}</p>
        </div>
        <a href="/admin/levels/create" wire:navigate class="btn-primary inline-flex">+ Add Level</a>
    </div>

    @if ($levels->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No levels configured</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                A typical Cameroonian secondary school has Forms 1 through 5 plus Lower &amp; Upper Sixth (7 levels).
            </p>
            <div class="flex justify-center gap-3">
                <a href="/admin/levels/create" wire:navigate class="btn-secondary inline-flex">Add Custom Level</a>
                <button wire:click="seedStandardLevels" class="btn-primary">Seed Standard Levels</button>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
                <thead class="bg-tmerc-neutral-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Order</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Class Sections</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Subjects</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tmerc-neutral-300">
                    @foreach ($levels as $level)
                        <tr class="hover:bg-tmerc-neutral-100/50">
                            <td class="px-4 py-3 text-tmerc-neutral-500">{{ $level->display_order }}</td>
                            <td class="px-4 py-3 font-medium text-tmerc-neutral-900">{{ $level->name }}</td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">{{ $level->class_sections_count }}</td>
                            <td class="px-4 py-3">
                                <a href="/admin/levels/{{ $level->id }}/subjects" wire:navigate
                                   class="text-tmerc-primary hover:underline text-sm">
                                    {{ $level->subjects_count }}
                                    @if ($level->subjects_count === 0)
                                        <span class="text-xs text-tmerc-warning">(set up)</span>
                                    @endif
                                </a>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="/admin/levels/{{ $level->id }}/subjects" wire:navigate
                                   class="text-tmerc-primary hover:underline text-xs mr-3">Subjects</a>
                                <a href="/admin/levels/{{ $level->id }}/edit" wire:navigate
                                   class="text-tmerc-primary hover:underline text-xs mr-3">Edit</a>
                                @if ($confirmingDeleteId === $level->id)
                                    <button wire:click="delete" class="text-tmerc-danger font-semibold text-xs mr-2">Confirm</button>
                                    <button wire:click="cancelDelete" class="text-tmerc-neutral-500 text-xs">Cancel</button>
                                @else
                                    <button wire:click="confirmDelete({{ $level->id }})" class="text-tmerc-danger hover:underline text-xs">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @include('livewire.partials.toast')
</div>
