<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-tmerc-neutral-900">My Classes</h1>
        <p class="text-sm text-tmerc-neutral-500 mt-1">
            Welcome back, {{ auth()->user()->name }}.
        </p>
    </div>

    @if (! $teacher)
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No teacher profile</h2>
            <p class="text-sm text-tmerc-neutral-500 max-w-md mx-auto">
                Your account has the teacher role but no teacher profile has been created yet. Contact your school administrator to set up your assignments.
            </p>
        </div>
    @elseif (! $term)
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No academic term yet</h2>
            <p class="text-sm text-tmerc-neutral-500 max-w-md mx-auto">
                The school administrator hasn't set up academic terms yet.
            </p>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-tmerc-neutral-500 mb-1">Active Term</label>
                <select wire:model.live="term_id" class="form-input-base">
                    @foreach ($allTerms as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->name }} · {{ $t->academicYear->label }}
                            {{ $t->is_locked ? '🔒' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <div class="text-xs">
                    @if ($term->is_locked)
                        <span class="px-2 py-1 rounded bg-red-50 text-tmerc-danger font-medium">🔒 Locked — read-only</span>
                    @else
                        <span class="px-2 py-1 rounded bg-tmerc-success/10 text-tmerc-success font-medium">Open for entry</span>
                    @endif
                </div>
            </div>
        </div>

        @if ($assignments->isEmpty())
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
                <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No assignments for this term</h2>
                <p class="text-sm text-tmerc-neutral-500 max-w-md mx-auto">
                    You're not assigned to any classes for {{ $term->name }} ({{ $term->academicYear->label }}).
                    Contact your school administrator if this looks wrong.
                </p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($assignments as $groupName => $classAssignments)
                    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
                        <div class="px-4 py-3 bg-tmerc-neutral-100 border-b border-tmerc-neutral-300">
                            <h3 class="font-semibold text-tmerc-neutral-900">{{ $groupName }}</h3>
                        </div>
                        <ul class="divide-y divide-tmerc-neutral-300">
                            @foreach ($classAssignments as $a)
                                <li class="px-4 py-3 flex items-center justify-between">
                                    <div>
                                        <div class="font-medium text-tmerc-neutral-900">{{ $a->subject->name }}</div>
                                        @if ($a->subject->code)
                                            <div class="text-xs text-tmerc-neutral-500">{{ $a->subject->code }}</div>
                                        @endif
                                    </div>
                                    <a href="/teacher/marks/entry/{{ $a->classSection->id }}/{{ $a->subject->id }}/{{ $term->id }}"
                                       wire:navigate
                                       class="btn-primary text-sm inline-flex">
                                        Open Marks Entry →
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
</div>
