<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Report Cards</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">
                Enter conduct + principal remarks per student, then preview or generate PDFs.
            </p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-4 mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs text-tmerc-neutral-500 mb-1">Class Section</label>
            <select wire:model.live="class_section_id" class="form-input-base">
                <option value="">Select class…</option>
                @foreach ($sections as $s)
                    <option value="{{ $s->id }}">{{ $s->level->name }} — {{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-tmerc-neutral-500 mb-1">Term</label>
            <select wire:model.live="term_id" class="form-input-base">
                <option value="">Select term…</option>
                @foreach ($allTerms as $t)
                    <option value="{{ $t->id }}">
                        {{ $t->name }} · {{ $t->academicYear->label }}
                        {{ $t->is_locked ? '🔒' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @if (! $class_section_id || ! $term_id)
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <p class="text-sm text-tmerc-neutral-500">Pick a class section and term to begin.</p>
        </div>
    @elseif ($students->isEmpty())
        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-12 text-center">
            <p class="text-sm text-tmerc-neutral-500">
                No active students in this class. Add students via
                <a href="/admin/students" wire:navigate class="text-tmerc-primary hover:underline">Students</a>.
            </p>
        </div>
    @else
        @if ($batchResult)
            <div class="alert {{ $batchResult['failed'] === 0 ? 'bg-tmerc-success/10 border-tmerc-success/30 text-tmerc-success' : 'bg-tmerc-warning/10 border-tmerc-warning/30 text-yellow-800' }} border mb-4 px-4 py-3 rounded">
                Batch generation complete in {{ $batchResult['elapsed'] }}s.
                <strong>{{ $batchResult['generated'] }}</strong> succeeded, <strong>{{ $batchResult['failed'] }}</strong> failed.
                @if (count($batchResult['errors']))
                    <details class="mt-2 text-xs">
                        <summary class="cursor-pointer">Show errors</summary>
                        <ul class="mt-1">
                            @foreach ($batchResult['errors'] as $err)
                                <li>· {{ $err }}</li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 mb-4 p-4 flex items-center justify-between">
            <div class="text-sm">
                <strong>{{ $students->count() }}</strong> active students.
                <span class="text-tmerc-neutral-500 ml-2">
                    {{ $reportCards->count() }} have generated PDFs.
                </span>
            </div>
            <button wire:click="generateAll"
                    wire:loading.attr="disabled"
                    wire:target="generateAll"
                    wire:confirm="Generate PDFs for all {{ $students->count() }} students? This will run synchronously and may take 30–90 seconds."
                    class="btn-primary">
                <span wire:loading.remove wire:target="generateAll">Generate All PDFs ({{ $students->count() }})</span>
                <span wire:loading wire:target="generateAll">Generating… (this may take a minute)</span>
            </button>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
                    <thead class="bg-tmerc-neutral-100">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">#</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Student</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider w-32">Conduct</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider w-20">Abs (h)</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Principal Remark</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Status</th>
                            <th class="px-3 py-2 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-tmerc-neutral-300">
                        @foreach ($students as $i => $student)
                            @php
                                $card = $reportCards->get($student->id);
                                $isBusy = $busyStudentId === $student->id;
                            @endphp
                            <tr class="hover:bg-tmerc-neutral-100/50 align-top">
                                <td class="px-3 py-2 text-tmerc-neutral-500 text-xs">{{ $i + 1 }}</td>
                                <td class="px-3 py-2">
                                    <div class="font-medium text-tmerc-neutral-900">{{ $student->last_name }} {{ $student->first_name }}</div>
                                    <div class="text-xs text-tmerc-neutral-500">{{ $student->matricule }}</div>
                                </td>
                                <td class="px-3 py-2">
                                    <select wire:model="conduct.{{ $student->id }}.rating"
                                            wire:change="saveConduct({{ $student->id }})"
                                            class="form-input-base text-xs">
                                        <option value="">—</option>
                                        <option value="excellent">Excellent</option>
                                        <option value="good">Good</option>
                                        <option value="average">Average</option>
                                        <option value="poor">Poor</option>
                                    </select>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="number" min="0"
                                           wire:model="conduct.{{ $student->id }}.absences_hours"
                                           wire:change="saveConduct({{ $student->id }})"
                                           class="form-input-base text-xs w-16 text-center" />
                                </td>
                                <td class="px-3 py-2">
                                    <textarea wire:model="remarks.{{ $student->id }}"
                                              wire:change="saveRemark({{ $student->id }})"
                                              rows="2"
                                              class="form-input-base text-xs w-full"
                                              placeholder="Principal remark…"></textarea>
                                </td>
                                <td class="px-3 py-2">
                                    @if ($card)
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-tmerc-success/10 text-tmerc-success font-medium">
                                            ✓ Generated
                                        </span>
                                        <div class="text-xs text-tmerc-neutral-500 mt-1">
                                            {{ $card->generated_at->format('d M H:i') }} · {{ $card->fileSizeKb() }} KB
                                        </div>
                                    @else
                                        <span class="text-xs text-tmerc-neutral-500">Not yet</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-right whitespace-nowrap">
                                    <a href="/admin/report-cards/preview-html/{{ $student->id }}/{{ $term_id }}"
                                       target="_blank"
                                       class="text-tmerc-neutral-500 hover:underline text-xs mr-2">
                                        Preview
                                    </a>
                                    <button wire:click="generateOne({{ $student->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="generateOne({{ $student->id }})"
                                            class="text-tmerc-primary hover:underline text-xs mr-2">
                                        @if ($isBusy)
                                            …
                                        @else
                                            {{ $card ? 'Regen' : 'Generate' }}
                                        @endif
                                    </button>
                                    @if ($card)
                                        <a href="/admin/report-cards/download/{{ $card->id }}"
                                           class="text-tmerc-success hover:underline text-xs font-medium">
                                            Download
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 text-xs text-tmerc-neutral-500">
            <p>
                <strong>Conduct &amp; remark autosave:</strong> changes are saved as soon as you change a dropdown or click out of a textarea.
                <strong>PDF generation</strong> currently runs synchronously per student; Phase 9 will queue this.
                <strong>Preview</strong> opens HTML in a new tab (no Browsershot needed) — useful for verifying data before generating PDFs.
            </p>
        </div>
    @endif

    @include('livewire.partials.toast')
</div>
