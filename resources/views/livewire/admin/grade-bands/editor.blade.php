<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">Grade Bands</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">
                Score-to-letter mapping used in calculations and PDF report cards. Bands must cover 0.00 to 20.00 with no overlaps.
            </p>
        </div>
        <button wire:click="resetToStandard"
                wire:confirm="Reset all bands to the Cameroon 7-band standard? Your customizations will be lost."
                class="btn-secondary inline-flex">
            Reset to Cameroon Standard
        </button>
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 overflow-hidden">
        <table class="min-w-full divide-y divide-tmerc-neutral-300 text-sm">
            <thead class="bg-tmerc-neutral-100">
                <tr>
                    <th class="px-3 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Order</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Min</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Max</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Letter</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Mention</th>
                    <th class="px-3 py-3 text-left text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">Pass</th>
                    <th class="px-3 py-3 text-right text-xs font-semibold text-tmerc-neutral-700 uppercase tracking-wider">×</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-tmerc-neutral-300">
                @foreach ($bands as $i => $band)
                    <tr>
                        <td class="px-3 py-2">
                            <input type="number" wire:model="bands.{{ $i }}.display_order" min="1" max="99"
                                class="form-input-base w-16 text-sm text-center" />
                        </td>
                        <td class="px-3 py-2">
                            <input type="number" step="0.01" wire:model="bands.{{ $i }}.min_score" min="0" max="20"
                                class="form-input-base w-20 text-sm @error('bands.'.$i.'.min_score') border-tmerc-danger @enderror" />
                            @error('bands.'.$i.'.min_score') <p class="text-xs text-tmerc-danger mt-1">{{ $message }}</p> @enderror
                        </td>
                        <td class="px-3 py-2">
                            <input type="number" step="0.01" wire:model="bands.{{ $i }}.max_score" min="0" max="20"
                                class="form-input-base w-20 text-sm @error('bands.'.$i.'.max_score') border-tmerc-danger @enderror" />
                            @error('bands.'.$i.'.max_score') <p class="text-xs text-tmerc-danger mt-1">{{ $message }}</p> @enderror
                        </td>
                        <td class="px-3 py-2">
                            <input type="text" wire:model="bands.{{ $i }}.letter" maxlength="4"
                                class="form-input-base w-16 text-sm font-semibold text-center @error('bands.'.$i.'.letter') border-tmerc-danger @enderror" />
                        </td>
                        <td class="px-3 py-2">
                            <input type="text" wire:model="bands.{{ $i }}.mention" maxlength="40"
                                class="form-input-base text-sm @error('bands.'.$i.'.mention') border-tmerc-danger @enderror" />
                        </td>
                        <td class="px-3 py-2">
                            <input type="checkbox" wire:model="bands.{{ $i }}.is_pass"
                                class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary" />
                        </td>
                        <td class="px-3 py-2 text-right">
                            <button type="button" wire:click="removeBand({{ $i }})"
                                    class="text-tmerc-danger hover:opacity-70" title="Remove band">×</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="px-4 py-3 bg-tmerc-neutral-100 border-t border-tmerc-neutral-300 flex items-center justify-between">
            <button type="button" wire:click="addBand" class="text-xs text-tmerc-primary hover:underline font-medium">
                + Add Band
            </button>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">Save Bands</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>

    <div class="mt-4 text-xs text-tmerc-neutral-500">
        <p><strong>Cameroon standard reference:</strong></p>
        <p>18.00–20.00 = A+ Excellent · 16.00–17.99 = A Very Good · 14.00–15.99 = B Good · 12.00–13.99 = C Fairly Good · 10.00–11.99 = D Pass (still pass) · 8.00–9.99 = E Weak (fail) · 0.00–7.99 = F Fail</p>
    </div>

    @include('livewire.partials.toast')
</div>
