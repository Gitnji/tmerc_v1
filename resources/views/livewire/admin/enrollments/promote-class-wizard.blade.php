<div>
    <div class="mb-6">
        <a href="/admin/students" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Students
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">Promote Class</h1>
        <p class="text-sm text-tmerc-neutral-500 mt-1">
            Move students from a source class+year to next year's class. Per-student decisions: promote, repeat, withdraw, or transfer to a custom class.
        </p>
    </div>

    {{-- Stepper --}}
    <ol class="flex items-center mb-8 max-w-3xl">
        @foreach (['Source', 'Target', 'Adjust', 'Confirm'] as $i => $label)
            @php $n = $i + 1; @endphp
            <li class="flex items-center {{ $n < 4 ? 'flex-1' : '' }}">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold
                        {{ $n < $step ? 'bg-tmerc-success text-white' : '' }}
                        {{ $n === $step ? 'bg-tmerc-primary text-white' : '' }}
                        {{ $n > $step ? 'bg-tmerc-neutral-100 text-tmerc-neutral-500' : '' }}">
                        {{ $n < $step ? '✓' : $n }}
                    </div>
                    <span class="text-sm {{ $n === $step ? 'font-semibold text-tmerc-neutral-900' : 'text-tmerc-neutral-500' }}">{{ $label }}</span>
                </div>
                @if ($n < 4)
                    <div class="flex-1 h-0.5 mx-3 {{ $n < $step ? 'bg-tmerc-success' : 'bg-tmerc-neutral-300' }}"></div>
                @endif
            </li>
        @endforeach
    </ol>

    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 max-w-4xl">

        {{-- Step 1 --}}
        @if ($step === 1)
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-1">Step 1 — Select Source Class</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6">Which class is being promoted out of?</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Source Academic Year</label>
                    <select wire:model="source_academic_year_id" class="form-input-base">
                        <option value="">Select…</option>
                        @foreach ($years as $y)
                            <option value="{{ $y->id }}">{{ $y->label }} {{ $y->is_current ? '(current)' : '' }}</option>
                        @endforeach
                    </select>
                    @error('source_academic_year_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Source Class</label>
                    <select wire:model="source_class_section_id" class="form-input-base">
                        <option value="">Select…</option>
                        @foreach ($sections as $s)
                            <option value="{{ $s->id }}">{{ $s->level->name }} — {{ $s->name }}</option>
                        @endforeach
                    </select>
                    @error('source_class_section_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
                </div>
            </div>
        @endif

        {{-- Step 2 --}}
        @if ($step === 2)
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-1">Step 2 — Select Target Class</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6">Default destination for promoted students. You can override per-student in step 3.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Target Academic Year</label>
                    <select wire:model="target_academic_year_id" class="form-input-base">
                        <option value="">Select…</option>
                        @foreach ($years as $y)
                            @if ($y->id !== $source_academic_year_id)
                                <option value="{{ $y->id }}">{{ $y->label }}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('target_academic_year_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Default Target Class</label>
                    <select wire:model="target_class_section_id" class="form-input-base">
                        <option value="">— No default (decide per-student) —</option>
                        @foreach ($sections as $s)
                            <option value="{{ $s->id }}">{{ $s->level->name }} — {{ $s->name }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-tmerc-neutral-500">Auto-suggested based on next level + same section name.</p>
                </div>
            </div>
        @endif

        {{-- Step 3 --}}
        @if ($step === 3)
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-1">Step 3 — Adjust Per-Student</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-4">Default action is "promote". Override below.</p>

            <div class="flex gap-2 mb-4 text-xs">
                <button type="button" wire:click="setAllAction('promote')" class="px-3 py-1 bg-tmerc-neutral-100 hover:bg-tmerc-neutral-300 rounded">Set all: Promote</button>
                <button type="button" wire:click="setAllAction('repeat')" class="px-3 py-1 bg-tmerc-neutral-100 hover:bg-tmerc-neutral-300 rounded">Set all: Repeat</button>
            </div>

            @if ($sourceStudents->isEmpty())
                <p class="text-sm text-tmerc-neutral-500 text-center py-8">No active students in source class.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-tmerc-neutral-100 border-b border-tmerc-neutral-300">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700">Student</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700">Action</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700">Custom Class (if applicable)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-tmerc-neutral-300">
                            @foreach ($sourceStudents as $s)
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="font-medium text-tmerc-neutral-900">{{ $s->fullName() }}</div>
                                        <div class="text-xs text-tmerc-neutral-500">{{ $s->matricule }}</div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <select wire:model="decisions.{{ $s->id }}.action" class="form-input-base text-sm">
                                            <option value="promote">Promote</option>
                                            <option value="repeat">Repeat year</option>
                                            <option value="withdraw">Withdraw</option>
                                            <option value="custom">Custom class</option>
                                        </select>
                                    </td>
                                    <td class="px-3 py-2">
                                        @if (($decisions[$s->id]['action'] ?? '') === 'custom')
                                            <select wire:model="decisions.{{ $s->id }}.custom_class_section_id" class="form-input-base text-sm">
                                                <option value="">Select class…</option>
                                                @foreach ($sections as $sec)
                                                    <option value="{{ $sec->id }}">{{ $sec->level->name }} — {{ $sec->name }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <span class="text-xs text-tmerc-neutral-300">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif

        {{-- Step 4 --}}
        @if ($step === 4)
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-1">Step 4 — Review &amp; Confirm</h2>
            <p class="text-sm text-tmerc-neutral-500 mb-6">Review the summary below. Confirm to commit.</p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-tmerc-success/10 rounded p-4 text-center">
                    <div class="text-2xl font-bold text-tmerc-success">{{ $stats['promoting'] }}</div>
                    <div class="text-xs text-tmerc-neutral-700">Promoting</div>
                </div>
                <div class="bg-tmerc-warning/10 rounded p-4 text-center">
                    <div class="text-2xl font-bold text-yellow-800">{{ $stats['repeating'] }}</div>
                    <div class="text-xs text-tmerc-neutral-700">Repeating</div>
                </div>
                <div class="bg-tmerc-danger/10 rounded p-4 text-center">
                    <div class="text-2xl font-bold text-tmerc-danger">{{ $stats['withdrawing'] }}</div>
                    <div class="text-xs text-tmerc-neutral-700">Withdrawing</div>
                </div>
                <div class="bg-tmerc-neutral-100 rounded p-4 text-center">
                    <div class="text-2xl font-bold text-tmerc-neutral-900">{{ $stats['custom'] }}</div>
                    <div class="text-xs text-tmerc-neutral-700">Custom Class</div>
                </div>
            </div>

            <div class="alert bg-blue-50 border-blue-200 text-blue-800 text-xs mb-4">
                This will create new <code>student_enrollments</code> rows for the target year and
                automatically flip <code>is_current</code> on existing enrollments via the StudentEnrollmentObserver.
                Withdrawn students are marked <code>is_active=false</code>. This action is reversible by re-running the wizard.
            </div>
        @endif

        {{-- Navigation --}}
        <div class="flex justify-between mt-6 pt-4 border-t border-tmerc-neutral-300">
            <button type="button" wire:click="previousStep"
                @if ($step === 1) disabled @endif
                class="btn-secondary disabled:opacity-50">
                ← Previous
            </button>

            @if ($step < 4)
                <button type="button" wire:click="nextStep" class="btn-primary">Next →</button>
            @else
                <button type="button" wire:click="commit" class="btn-primary"
                    wire:confirm="Commit promotion? This will create new enrollment rows.">
                    Confirm &amp; Commit Promotion
                </button>
            @endif
        </div>
    </div>

    @include('livewire.partials.toast')
</div>
