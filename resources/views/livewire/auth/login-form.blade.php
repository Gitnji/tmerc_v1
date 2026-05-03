<div>
    <h2 class="text-xl font-semibold text-tmerc-neutral-900 mb-1">Sign in</h2>
    <p class="text-sm text-tmerc-neutral-500 mb-6">
        Welcome back. Sign in to continue.
    </p>

    @if ($errors->has('email') && ! $errors->has('password'))
        <div class="mb-4">
            <x-ui.alert variant="error">
                {{ $errors->first('email') }}
            </x-ui.alert>
        </div>
    @endif

    <form wire:submit="authenticate" class="space-y-4">
        <x-ui.input
            label="Email"
            name="email"
            type="email"
            wire:model="email"
            :error="$errors->has('password') ? $errors->first('email') : null"
            :required="true"
            autocomplete="email"
            autofocus
        />

        <x-ui.input
            label="Password"
            name="password"
            type="password"
            wire:model="password"
            :error="$errors->first('password')"
            :required="true"
            autocomplete="current-password"
        />

        <label class="flex items-center text-sm text-tmerc-neutral-700">
            <input type="checkbox"
                   wire:model="remember"
                   class="rounded border-tmerc-neutral-300 text-tmerc-primary focus:ring-tmerc-primary mr-2">
            Remember me
        </label>

        <x-ui.button type="submit"
                     class="w-full"
                     wire:loading.attr="disabled"
                     wire:target="authenticate">
            <span wire:loading.remove wire:target="authenticate">Sign in</span>
            <span wire:loading wire:target="authenticate">Signing in...</span>
        </x-ui.button>
    </form>

    <p class="mt-6 text-xs text-center text-tmerc-neutral-500">
        Forgot password? Contact your administrator.
    </p>
</div>
