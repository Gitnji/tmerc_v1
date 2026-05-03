<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-tmerc-neutral-900">School Profile</h1>
            <p class="text-sm text-tmerc-neutral-500 mt-1">
                @if ($school)
                    Update school information shown across the system and on report cards.
                @else
                    Configure your school. This is the first step before any other setup.
                @endif
            </p>
        </div>
        @if ($school)
            <span class="text-xs px-3 py-1.5 rounded-full bg-tmerc-success/10 text-tmerc-success font-medium">
                Configured
            </span>
        @else
            <span class="text-xs px-3 py-1.5 rounded-full bg-tmerc-warning/10 text-yellow-800 font-medium">
                Not yet configured
            </span>
        @endif
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-6 max-w-3xl">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Full Name" name="name" wire:model="name"
                :error="$errors->first('name')" :required="true"
                placeholder="e.g. Imperial Comprehensive College" />

            <x-ui.input
                label="Short Name" name="short_name" wire:model="short_name"
                :error="$errors->first('short_name')"
                placeholder="e.g. ICC" hint="Shown on report cards." />
        </div>

        <x-ui.input
            label="Motto" name="motto" wire:model="motto"
            :error="$errors->first('motto')"
            placeholder="e.g. Knowledge, Discipline, Excellence" />

        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Address</label>
            <textarea
                wire:model="address" rows="3"
                class="form-input-base @error('address') border-tmerc-danger @enderror"
                placeholder="P.O. Box · Street · City"></textarea>
            @error('address')
                <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Phone" name="phone" wire:model="phone"
                :error="$errors->first('phone')"
                placeholder="+237 6XX XXX XXX" />

            <x-ui.input
                label="Email" name="email" type="email" wire:model="email"
                :error="$errors->first('email')"
                placeholder="info@school.cm" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                    Region <span class="text-tmerc-danger">*</span>
                </label>
                <select wire:model="region"
                    class="form-input-base @error('region') border-tmerc-danger @enderror">
                    <option value="">Select region…</option>
                    @foreach ($regions as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('region')
                    <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-tmerc-neutral-500">Used in the bilingual ministry header on report cards.</p>
            </div>

            <x-ui.input
                label="Principal's Name" name="principal_name" wire:model="principal_name"
                :error="$errors->first('principal_name')" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Pass Mark (out of 20)" name="pass_mark" type="number"
                wire:model="pass_mark" min="1" max="19"
                :error="$errors->first('pass_mark')" :required="true"
                hint="Default 10. Marks below this are flagged as failing." />

            <div>
                <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Maximum Mark</label>
                <input type="text" disabled value="20"
                    class="form-input-base bg-tmerc-neutral-100 text-tmerc-neutral-500" />
                <p class="mt-1 text-xs text-tmerc-neutral-500">Locked at 20 for v1 (Cameroon standard).</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">School Logo</label>
            @if ($school?->logo_path)
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ Storage::disk('public')->url($school->logo_path) }}"
                         alt="School logo" class="h-16 w-16 object-contain border rounded" />
                    <span class="text-xs text-tmerc-neutral-500">Current logo</span>
                </div>
            @endif
            <input type="file" wire:model="logo" accept="image/jpeg,image/png,image/webp"
                class="block text-sm text-tmerc-neutral-700 file:mr-3 file:py-2 file:px-4 file:rounded file:border-0 file:bg-tmerc-primary file:text-white file:hover:bg-tmerc-primary-hover" />
            @error('logo')
                <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-xs text-tmerc-neutral-500">JPG, PNG, or WebP. Max 2MB.</p>
            @if ($logo)
                <p class="mt-2 text-xs text-tmerc-success">New logo selected — click Save to apply.</p>
            @endif
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-tmerc-neutral-300">
            <p class="text-xs text-tmerc-neutral-500">
                @if ($school)
                    Last updated: {{ $school->updated_at->diffForHumans() }}
                @endif
            </p>
            <x-ui.button type="submit"
                wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">Save Changes</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>

    @include('livewire.partials.toast')
</div>
