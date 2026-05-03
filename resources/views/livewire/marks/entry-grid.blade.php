<div>
    <div class="mb-6">
        <a href="{{ $isAdmin ? '/admin/teacher-assignments' : '/teacher/dashboard' }}" wire:navigate
           class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back
        </a>
        <div class="flex items-baseline justify-between mt-2">
            <div>
                <h1 class="text-2xl font-bold text-tmerc-neutral-900">
                    {{ $classSection->level->name }} — {{ $classSection->name }} · {{ $subject->name }}
                </h1>
                <p class="text-sm text-tmerc-neutral-500 mt-1">
                    {{ $term->name }} ({{ $term->academicYear->label }}) ·
                    {{ $term->sequenceLabel() }} &amp; {{ $term->examinationLabel() }}
                </p>
            </div>
            <div class="text-sm text-right">
                <div class="text-tmerc-neutral-500">{{ $filledCells }} / {{ $totalCells }} entered</div>
                <div class="font-semibold text-tmerc-neutral-900">{{ $pctComplete }}%</div>
            </div>
        </div>
    </div>

    @if ($isLocked && ! $isAdmin)
        <div class="alert bg-red-50 border border-red-200 text-red-800 mb-6 px-4 py-3 rounded">
            <strong>Term is locked.</strong> Marks cannot be entered. Contact your school administrator if changes are needed.
        </div>
    @elseif ($isLocked && $isAdmin)
        <div class="alert bg-yellow-50 border border-yellow-200 text-yellow-800 mb-6 px-4 py-3 rounded">
            <strong>Term is locked.</strong> Admin override active — your edits will be saved and audit-logged.
        </div>
    @endif

    @if ($students->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-tmerc-neutral-900 mb-2">No active students</h2>
            <p class="text-sm text-tmerc-neutral-500">{{ $classSection->level->name }} — {{ $classSection->name }} has no active students enrolled.</p>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-tmerc-neutral-100 border-b border-tmerc-neutral-300">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider w-10">#</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Student</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider w-44">{{ $term->sequenceLabel() }}</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider w-44">{{ $term->examinationLabel() }}</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider w-20">Avg/20</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider w-16">Letter</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-tmerc-neutral-300">
                        @foreach ($students as $i => $student)
                            @php
                                $seqKey = "{$student->id}:sequence";
                                $examKey = "{$student->id}:examination";
                                $seq = $marks[$seqKey] ?? '';
                                $exam = $marks[$examKey] ?? '';
                                $avg = (is_numeric($seq) && is_numeric($exam))
                                    ? round((floatval($seq) + floatval($exam)) / 2, 2)
                                    : null;

                                $letter = null;
                                $isPassing = null;
                                if ($avg !== null) {
                                    foreach ($gradeBands as $b) {
                                        if ($avg >= $b['min_score'] && $avg <= $b['max_score']) {
                                            $letter = $b['letter'];
                                            $isPassing = $b['is_pass'];
                                            break;
                                        }
                                    }
                                }
                            @endphp
                            <tr class="hover:bg-tmerc-neutral-100/50 {{ $isPassing === false ? 'bg-red-50/40' : '' }}">
                                <td class="px-3 py-2 text-tmerc-neutral-500 text-xs">{{ $i + 1 }}</td>
                                <td class="px-3 py-2">
                                    <div class="font-medium text-tmerc-neutral-900">{{ $student->last_name }} {{ $student->first_name }}</div>
                                    <div class="text-xs text-tmerc-neutral-500">{{ $student->matricule }}</div>
                                </td>

                                {{-- Sequence cell --}}
                                <td class="px-3 py-2">
                                    @php
                                        $stat = $cellStatus[$seqKey] ?? 'idle';
                                        $err  = $cellErrors[$seqKey] ?? null;
                                    @endphp
                                    <div class="flex items-center gap-2">
                                        <input type="number" step="0.25" min="0" max="20"
                                               wire:model.live.debounce.1500ms="marks.{{ $seqKey }}"
                                               @if ($isLocked && ! $isAdmin) disabled @endif
                                               class="form-input-base w-20 text-sm text-center
                                                   @if ($stat === 'error') border-tmerc-danger ring-tmerc-danger/40
                                                   @elseif ($stat === 'saved') border-tmerc-success/60
                                                   @endif" />
                                        @if ($stat === 'saving')
                                            <span class="text-xs text-tmerc-warning" title="Saving…">⟳</span>
                                        @elseif ($stat === 'saved')
                                            <span class="text-xs text-tmerc-success" title="Saved">✓</span>
                                        @elseif ($stat === 'error')
                                            <span class="text-xs text-tmerc-danger" title="{{ $err }}">✗</span>
                                        @endif
                                    </div>
                                    @if ($err)
                                        <p class="text-xs text-tmerc-danger mt-1">{{ $err }}</p>
                                    @endif
                                </td>

                                {{-- Examination cell --}}
                                <td class="px-3 py-2">
                                    @php
                                        $stat = $cellStatus[$examKey] ?? 'idle';
                                        $err  = $cellErrors[$examKey] ?? null;
                                    @endphp
                                    <div class="flex items-center gap-2">
                                        <input type="number" step="0.25" min="0" max="20"
                                               wire:model.live.debounce.1500ms="marks.{{ $examKey }}"
                                               @if ($isLocked && ! $isAdmin) disabled @endif
                                               class="form-input-base w-20 text-sm text-center
                                                   @if ($stat === 'error') border-tmerc-danger ring-tmerc-danger/40
                                                   @elseif ($stat === 'saved') border-tmerc-success/60
                                                   @endif" />
                                        @if ($stat === 'saving')
                                            <span class="text-xs text-tmerc-warning" title="Saving…">⟳</span>
                                        @elseif ($stat === 'saved')
                                            <span class="text-xs text-tmerc-success" title="Saved">✓</span>
                                        @elseif ($stat === 'error')
                                            <span class="text-xs text-tmerc-danger" title="{{ $err }}">✗</span>
                                        @endif
                                    </div>
                                    @if ($err)
                                        <p class="text-xs text-tmerc-danger mt-1">{{ $err }}</p>
                                    @endif
                                </td>

                                <td class="px-3 py-2 font-medium text-tmerc-neutral-900">
                                    {{ $avg !== null ? number_format($avg, 2) : '—' }}
                                </td>
                                <td class="px-3 py-2 font-bold {{ $isPassing === false ? 'text-tmerc-danger' : ($isPassing === true ? 'text-tmerc-success' : 'text-tmerc-neutral-300') }}">
                                    {{ $letter ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 text-xs text-tmerc-neutral-500">
            <p>
                <strong>Autosave is on.</strong> Type a score (0–20, up to 2 decimals) and pause briefly — it saves automatically.
                Empty the field to clear a score. Per-subject average = (Sequence + Examination) / 2 per
                <code>CHANGE #17</code>; weighted formula deferred to v2.
            </p>
            @if ($isAdmin)
                <p class="mt-2">
                    <strong>Admin mode:</strong> Your changes are audit-logged with you as the causer. View entries at <code>/admin/audit-log</code> (Phase 9).
                </p>
            @endif
        </div>
    @endif
</div>
