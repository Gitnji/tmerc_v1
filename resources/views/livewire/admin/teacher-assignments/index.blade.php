<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Teacher Assignments</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">
                Who teaches what to whom this year. Each row is one (teacher × class × subject) tuple.
            </p>
        </div>
        <a href="/admin/teacher-assignments/multi-assign" wire:navigate class="btn-primary inline-flex">
            Multi-Assign Teacher
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs text-tmerc-neutral-500 mb-1">Academic Year</label>
            <select wire:model.live="academic_year_id" class="form-input-base">
                <option value="">Select year…</option>
                @foreach ($years as $y)
                    <option value="{{ $y->id }}">{{ $y->label }} {{ $y->is_current ? '(current)' : '' }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-tmerc-neutral-500 mb-1">Teacher</label>
            <select wire:model.live="teacher_id" class="form-input-base">
                <option value="">All teachers</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}">{{ $t->name() }} ({{ $t->employee_id }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-tmerc-neutral-500 mb-1">Class</label>
            <select wire:model.live="class_section_id" class="form-input-base">
                <option value="">All classes</option>
                @foreach ($sections as $s)
                    <option value="{{ $s->id }}">{{ $s->level->name }} — {{ $s->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @php
        // Find current/active term in selected year for the "Open Marks" link
        $activeTerm = null;
        if ($academic_year_id) {
            $activeTerm = \App\Models\Term::where('academic_year_id', $academic_year_id)
                ->where('is_locked', false)
                ->orderBy('term_number')
                ->first()
                ?? \App\Models\Term::where('academic_year_id', $academic_year_id)
                    ->orderBy('term_number')->first();
        }
    @endphp

    @if (! $academic_year_id)
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <p class="text-sm text-tmerc-neutral-500">Pick an academic year above to view assignments.</p>
        </div>
    @elseif ($assignments->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No assignments for this filter</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6 max-w-md mx-auto">
                Use Multi-Assign to set up which classes and subjects each teacher handles.
            </p>
            <a href="/admin/teacher-assignments/multi-assign" wire:navigate class="btn-primary inline-flex">
                Multi-Assign Teacher
            </a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
                <thead class="bg-tmerc-neutral-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Teacher</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Class</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Subject</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-tmerc-neutral-300">
                    @foreach ($assignments as $a)
                        <tr class="hover:bg-tmerc-neutral-100/50">
                            <td class="px-4 py-3 font-medium text-tmerc-neutral-900">
                                {{ $a->teacher->name() }}
                                <div class="text-xs text-tmerc-neutral-500">{{ $a->teacher->user->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">
                                {{ $a->classSection->level->name }} — {{ $a->classSection->name }}
                            </td>
                            <td class="px-4 py-3 text-tmerc-neutral-700">
                                {{ $a->subject->name }}
                                @if ($a->subject->code)
                                    <code class="text-xs bg-tmerc-neutral-100 px-1.5 py-0.5 rounded ml-1">{{ $a->subject->code }}</code>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if ($activeTerm)
                                    <a href="/admin/marks/entry/{{ $a->classSection->id }}/{{ $a->subject->id }}/{{ $activeTerm->id }}"
                                       wire:navigate
                                       class="text-tmerc-primary hover:underline text-xs mr-3">
                                        Open Marks
                                    </a>
                                @endif
                                <button wire:click="deleteAssignment({{ $a->id }})"
                                        wire:confirm="Remove this assignment? Existing marks for this class+subject will not be affected."
                                        class="text-tmerc-danger hover:underline text-xs">
                                    Remove
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $assignments->links() }}</div>
    @endif

    @include('livewire.partials.toast')
</div>
