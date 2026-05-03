<div>
    <div class="mb-6">
        <a href="/admin/students" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Students
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">
            {{ $studentId ? 'Edit Student' : 'New Student' }}
        </h1>
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-5 max-w-3xl">

        {{-- Class assignment --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                    Level <span class="text-tmerc-danger">*</span>
                </label>
                <select wire:model.live="level_id"
                    class="form-input-base @error('level_id') border-tmerc-danger @enderror">
                    <option value="">Select level…</option>
                    @foreach ($levels as $l)
                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                    @endforeach
                </select>
                @error('level_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                    Class Section <span class="text-tmerc-danger">*</span>
                </label>
                <select wire:model="class_section_id"
                    class="form-input-base @error('class_section_id') border-tmerc-danger @enderror"
                    @if (! $level_id) disabled @endif>
                    <option value="">{{ $level_id ? 'Select section…' : 'Select level first' }}</option>
                    @foreach ($sections as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
                @error('class_section_id') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
            </div>
        </div>

        <hr class="border-tmerc-neutral-300">

        {{-- Identity --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Matricule" name="matricule" wire:model="matricule"
                :error="$errors->first('matricule')" :required="true"
                placeholder="e.g. ICC-2025-001" />

            <div>
                <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">
                    Gender <span class="text-tmerc-danger">*</span>
                </label>
                <div class="flex gap-4 mt-2">
                    <label class="flex items-center gap-2">
                        <input type="radio" wire:model="gender" value="male"
                               class="text-tmerc-primary focus:ring-tmerc-primary">
                        Male
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" wire:model="gender" value="female"
                               class="text-tmerc-primary focus:ring-tmerc-primary">
                        Female
                    </label>
                </div>
                @error('gender') <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="First Name" name="first_name" wire:model="first_name"
                :error="$errors->first('first_name')" :required="true" />

            <x-ui.input
                label="Last Name" name="last_name" wire:model="last_name"
                :error="$errors->first('last_name')" :required="true" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Date of Birth" name="date_of_birth" type="date"
                wire:model="date_of_birth"
                :error="$errors->first('date_of_birth')" />

            <x-ui.input
                label="Place of Birth" name="place_of_birth" wire:model="place_of_birth"
                :error="$errors->first('place_of_birth')"
                placeholder="e.g. Bamenda" />
        </div>

        <hr class="border-tmerc-neutral-300">

        {{-- Parent contact --}}
        <h3 class="text-sm font-semibold text-tmerc-neutral-700">Parent / Guardian</h3>

        <x-ui.input
            label="Parent Name" name="parent_name" wire:model="parent_name"
            :error="$errors->first('parent_name')" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Parent Phone" name="parent_phone" wire:model="parent_phone"
                :error="$errors->first('parent_phone')"
                placeholder="+237 6XX XXX XXX" />

            <x-ui.input
                label="Parent Email" name="parent_email" type="email" wire:model="parent_email"
                :error="$errors->first('parent_email')" />
        </div>

        <hr class="border-tmerc-neutral-300">

        {{-- Enrollment & status --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Enrolled On" name="enrolled_on" type="date"
                wire:model="enrolled_on"
                :error="$errors->first('enrolled_on')" :required="true" />

            <label class="flex items-center gap-2 mt-7">
                <input type="checkbox" wire:model="is_active"
                       class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary">
                <span class="text-sm text-tmerc-neutral-700">Student is active</span>
            </label>
        </div>

        {{-- Photo upload --}}
        <div>
            <label class="block text-sm font-medium text-tmerc-neutral-700 mb-1">Photo</label>
            @if ($current?->photo_path)
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ Storage::disk('public')->url($current->photo_path) }}"
                         alt="Student photo" class="h-16 w-16 rounded object-cover border" />
                    <span class="text-xs text-tmerc-neutral-500">Current photo</span>
                </div>
            @endif
            <input type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp"
                class="block text-sm text-tmerc-neutral-700 file:mr-3 file:py-2 file:px-4 file:rounded file:border-0 file:bg-tmerc-primary file:text-white file:hover:bg-tmerc-primary-hover" />
            @error('photo')
                <p class="mt-1 text-xs text-tmerc-danger">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-xs text-tmerc-neutral-500">JPG, PNG, or WebP. Max 1MB.</p>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-tmerc-neutral-300">
            <a href="/admin/students" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">{{ $studentId ? 'Save Changes' : 'Create Student' }}</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>
</div>
