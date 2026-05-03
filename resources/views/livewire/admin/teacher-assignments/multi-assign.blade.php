<div>
    <div class="mb-6">
        <a href="/admin/teacher-assignments" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Assignments
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">Multi-Assign Teacher</h1>
        <p class="text-sm text-tmerc-neutral-500 mt-1">
            Pick a teacher and academic year, then check off all the (class × subject) tuples they handle. Saving diffs against current assignments — adds new, removes unchecked.
        </p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Teacher</label>
            <select wire:model.live="teacher_id" class="form-input-base">
                <option value="">Select teacher…</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}">{{ $t->name() }} ({{ $t->employee_id }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Academic Year</label>
            <select wire:model.live="academic_year_id" class="form-input-base">
                <option value="">Select year…</option>
                @foreach ($years as $y)
                    <option value="{{ $y->id }}">{{ $y->label }} {{ $y->is_current ? '(current)' : '' }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if (! $teacher_id || ! $academic_year_id)
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <p class="text-sm text-tmerc-neutral-500">Pick both a teacher and academic year to begin.</p>
        </div>
    @elseif ($sections->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <p class="text-sm text-tmerc-neutral-500">
                No class sections in this school. Create them in
                <a href="/admin/class-sections" wire:navigate class="text-tmerc-primary hover:underline">Class Sections</a> first.
            </p>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 mb-4 px-4 py-3 flex items-center justify-between">
            <div class="text-sm">
                <span class="font-semibold text-tmerc-neutral-900">{{ count($selected) }}</span>
                <span class="text-tmerc-neutral-500">tuple(s) selected</span>
            </div>
            <button wire:click="save" class="btn-primary">Save Assignments</button>
        </div>

        <div class="space-y-4">
            @foreach ($sections as $section)
                @php
                    $subjects = $section->level->subjects;
                    $sectionSubjectIds = $subjects->pluck('id')->all();
                @endphp
                <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
                    <div class="px-4 py-3 bg-tmerc-neutral-100 border-b border-tmerc-neutral-300 flex items-center justify-between">
                        <h3 class="font-semibold text-tmerc-neutral-900">
                            {{ $section->level->name }} — {{ $section->name }}
                            <span class="text-xs text-tmerc-neutral-500 font-normal ml-2">
                                ({{ $subjects->count() }} subject{{ $subjects->count() === 1 ? '' : 's' }} attached)
                            </span>
                        </h3>
                        @if ($subjects->count() > 0)
                            <div class="flex gap-2 text-xs">
                                <button wire:click="selectAllForSection({{ $section->id }}, {{ json_encode($sectionSubjectIds) }})"
                                        class="text-tmerc-primary hover:underline">All</button>
                                <span class="text-tmerc-neutral-300">·</span>
                                <button wire:click="clearAllForSection({{ $section->id }}, {{ json_encode($sectionSubjectIds) }})"
                                        class="text-tmerc-neutral-500 hover:underline">None</button>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        @if ($subjects->isEmpty())
                            <p class="text-xs text-tmerc-neutral-500 italic">
                                No subjects attached to {{ $section->level->name }}. Attach subjects in
                                <a href="/admin/levels/{{ $section->level_id }}/subjects" wire:navigate
                                   class="text-tmerc-primary hover:underline">Levels → Subjects</a> first.
                            </p>
                        @else
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                @foreach ($subjects as $subject)
                                    @php $key = "{$section->id}:{$subject->id}"; @endphp
                                    <label class="flex items-center gap-2 p-2 rounded hover:bg-tmerc-neutral-100 cursor-pointer text-sm">
                                        <input type="checkbox" value="{{ $key }}"
                                               wire:model="selected"
                                               class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary">
                                        <span>
                                            {{ $subject->name }}
                                            <span class="text-xs text-tmerc-neutral-500">(coef {{ $subject->pivot->coefficient }})</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="/admin/teacher-assignments" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <button wire:click="save" class="btn-primary"
                    wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">
                    Save Assignments ({{ count($selected) }} selected)
                </span>
                <span wire:loading wire:target="save">Saving…</span>
            </button>
        </div>
    @endif

    @include('livewire.partials.toast')
</div>
