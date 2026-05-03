<div>
    <div class="mb-6">
        <a href="/admin/teachers" wire:navigate class="text-sm text-tmerc-neutral-500 hover:text-tmerc-primary">
            ← Back to Teachers
        </a>
        <h1 class="text-2xl font-bold text-tmerc-neutral-900 mt-2">
            {{ $teacherId ? 'Edit Teacher' : 'New Teacher' }}
        </h1>
    </div>

    <form wire:submit="save" class="bg-white rounded-lg shadow-sm border border-tmerc-neutral-300 p-6 space-y-5 max-w-2xl">

        {{-- Account / login --}}
        <h3 class="text-sm font-semibold text-tmerc-neutral-700">Login Account</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Full Name" name="name" wire:model="name"
                :error="$errors->first('name')" :required="true"
                placeholder="e.g. Mr. Afanyu Lionel" />

            <x-ui.input
                label="Email" name="email" type="email" wire:model="email"
                :error="$errors->first('email')" :required="true"
                placeholder="lionel@school.cm" />
        </div>

        @if (! $teacherId)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-ui.input
                    label="Initial Password" name="password" type="password"
                    wire:model="password"
                    :error="$errors->first('password')" :required="true"
                    hint="Min. 8 characters. Share with the teacher securely." />

                <x-ui.input
                    label="Confirm Password" name="password_confirmation" type="password"
                    wire:model="password_confirmation"
                    :required="true" />
            </div>
        @else
            <div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model.live="resetPassword"
                           class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary">
                    <span>Reset this teacher's password</span>
                </label>
                @if ($resetPassword)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                        <x-ui.input
                            label="New Password" name="password" type="password"
                            wire:model="password"
                            :error="$errors->first('password')" :required="true" />

                        <x-ui.input
                            label="Confirm New Password" name="password_confirmation" type="password"
                            wire:model="password_confirmation"
                            :required="true" />
                    </div>
                @endif
            </div>
        @endif

        <hr class="border-tmerc-neutral-300">

        {{-- Employment context --}}
        <h3 class="text-sm font-semibold text-tmerc-neutral-700">Employment</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Employee ID" name="employee_id" wire:model="employee_id"
                :error="$errors->first('employee_id')" :required="true"
                placeholder="e.g. ICC-TCH-014"
                hint="Unique within school. Often appears on stamps and signatures." />

            <x-ui.input
                label="Date Hired" name="date_hired" type="date" wire:model="date_hired"
                :error="$errors->first('date_hired')" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-ui.input
                label="Qualification" name="qualification" wire:model="qualification"
                :error="$errors->first('qualification')"
                placeholder="e.g. M.Sc. Computer Science (UB)" />

            <x-ui.input
                label="Specialty" name="specialty" wire:model="specialty"
                :error="$errors->first('specialty')"
                placeholder="e.g. Mathematics, English Language" />
        </div>

        <x-ui.input
            label="Phone" name="phone" wire:model="phone"
            :error="$errors->first('phone')"
            placeholder="+237 6XX XXX XXX" />

        <label class="flex items-start gap-2 text-sm">
            <input type="checkbox" wire:model="is_active"
                   class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary mt-0.5">
            <span>
                <span class="font-medium">Account is active</span>
                <span class="block text-xs text-tmerc-neutral-500">
                    Inactive teachers cannot log in. Their existing assignments and historical marks are preserved.
                </span>
            </span>
        </label>

        <div class="flex justify-end gap-3 pt-4 border-t border-tmerc-neutral-300">
            <a href="/admin/teachers" wire:navigate class="btn-secondary inline-flex">Cancel</a>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">{{ $teacherId ? 'Save Changes' : 'Create Teacher' }}</span>
                <span wire:loading wire:target="save">Saving…</span>
            </x-ui.button>
        </div>
    </form>
</div>
