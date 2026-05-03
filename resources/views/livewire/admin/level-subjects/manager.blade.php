<div>
    <div class="mb-6">
        <a href="/admin/levels" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Levels
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">
            {{ $level->name }} — Subjects
        </h1>
        <p class="text-sm text-tmerc-neutral-500 mt-1">
            Attach subjects to this level and set the coefficient that will be used in weighted averages.
            Per Cameroon Anglophone standard, e.g. Mathematics has coefficient 3 in Forms 1–3 and 5 in Forms 4–Upper Sixth.
        </p>
    </div>

    <form wire:submit="save">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- LEFT PANEL — Available subjects --}}
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300">
                <div class="px-4 py-3 border-b border-tmerc-neutral-300 flex items-center justify-between">
                    <h2 class="font-semibold text-tmerc-neutral-900">Available Subjects</h2>
                    <button type="button" wire:click="$set('showAddCustom', true)"
                            class="text-xs text-tmerc-primary hover:underline font-medium">
                        + Add Custom Subject
                    </button>
                </div>
                <div class="p-4 max-h-[600px] overflow-y-auto">
                    @if ($available->isEmpty())
                        <p class="text-sm text-tmerc-neutral-500 text-center py-8">
                            All school subjects are already attached. Create more in
                            <a href="/admin/subjects" wire:navigate class="text-tmerc-primary hover:underline">Subjects</a>
                            or use Add Custom Subject above.
                        </p>
                    @else
                        <div class="space-y-2">
                            @foreach ($available as $s)
                                <label class="flex items-center gap-3 p-2 rounded hover:bg-tmerc-neutral-100 cursor-pointer">
                                    <input type="checkbox"
                                           wire:click="toggleAttach({{ $s->id }})"
                                           @checked(isset($pendingAttach[$s->id]))
                                           class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary" />
                                    <div class="flex-1">
                                        <div class="text-sm font-medium text-tmerc-neutral-900">{{ $s->name }}</div>
                                        @if ($s->code)
                                            <div class="text-xs text-tmerc-neutral-500">{{ $s->code }}</div>
                                        @endif
                                    </div>
                                    @if (isset($pendingAttach[$s->id]))
                                        <input type="number"
                                               wire:model="pendingAttach.{{ $s->id }}"
                                               min="1" max="10"
                                               class="w-16 form-input-base text-sm text-center"
                                               aria-label="Coefficient" />
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- RIGHT PANEL — Attached subjects --}}
            <div class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300">
                <div class="px-4 py-3 border-b border-tmerc-neutral-300">
                    <h2 class="font-semibold text-tmerc-neutral-900">
                        Attached to {{ $level->name }}
                        <span class="text-xs text-tmerc-neutral-500 font-normal ml-2">
                            ({{ count($attached) }} subject{{ count($attached) === 1 ? '' : 's' }})
                        </span>
                    </h2>
                </div>
                <div class="p-4 max-h-[600px] overflow-y-auto">
                    @if (empty($attached))
                        <p class="text-sm text-tmerc-neutral-500 text-center py-8">
                            {{ $level->name }} has no subjects yet. Select from the left panel,
                            or click "Add Custom Subject" to create one inline.
                        </p>
                    @else
                        <div class="space-y-2">
                            @foreach ($attached as $subjectId => $data)
                                <div class="flex items-center gap-3 p-2 rounded border border-tmerc-neutral-300">
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-medium text-tmerc-neutral-900 truncate">{{ $data['name'] }}</div>
                                        @if (! empty($data['code']))
                                            <div class="text-xs text-tmerc-neutral-500">{{ $data['code'] }}</div>
                                        @endif
                                    </div>
                                    <div>
                                        <label class="text-xs text-tmerc-neutral-500 block">Coef</label>
                                        <input type="number"
                                               wire:model="attached.{{ $subjectId }}.coefficient"
                                               min="1" max="10"
                                               class="w-16 form-input-base text-sm text-center" />
                                    </div>
                                    <label class="flex items-center gap-1 text-xs text-tmerc-neutral-700">
                                        <input type="checkbox"
                                               wire:model="attached.{{ $subjectId }}.is_active"
                                               class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary" />
                                        Active
                                    </label>
                                    <button type="button" wire:click="detach({{ $subjectId }})"
                                            class="text-tmerc-danger hover:opacity-70" title="Remove">
                                        ×
                                    </button>
                                </div>
                                @error('attached.'.$subjectId.'.coefficient')
                                    <p class="text-xs text-tmerc-danger ml-2">{{ $message }}</p>
                                @enderror
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="/admin/levels" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <x-ui.button type="submit"
                wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">
                    Save Changes
                    @if (count($pendingAttach) > 0 || count($attached) > 0)
                        ({{ count($pendingAttach) }} new, {{ count($attached) }} kept)
                    @endif
                </span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>

    {{-- Add Custom Subject modal --}}
    @if ($showAddCustom)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
             x-data x-on:keydown.escape.window="$wire.set('showAddCustom', false)">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-tmerc-neutral-900 mb-4">
                    Add Custom Subject for {{ $level->name }}
                </h3>
                <div class="space-y-4">
                    <x-ui.input label="Subject Name" name="newSubjectName"
                                wire:model="newSubjectName"
                                :error="$errors->first('newSubjectName')" :required="true"
                                placeholder="e.g. Manual Labour" />

                    <x-ui.input label="Subject Code" name="newSubjectCode"
                                wire:model="newSubjectCode"
                                :error="$errors->first('newSubjectCode')"
                                placeholder="optional" />

                    <x-ui.input label="Coefficient (for this level)" name="newSubjectCoefficient"
                                type="number"
                                wire:model="newSubjectCoefficient" min="1" max="10"
                                :error="$errors->first('newSubjectCoefficient')" :required="true" />
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" wire:click="$set('showAddCustom', false)"
                            class="btn-secondary">Cancel</button>
                    <button type="button" wire:click="addCustomSubject" class="btn-primary">
                        Create &amp; Attach
                    </button>
                </div>
            </div>
        </div>
    @endif

    @include('livewire.partials.toast')
</div>
