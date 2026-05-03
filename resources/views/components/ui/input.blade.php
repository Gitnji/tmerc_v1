@props([
    'label'    => null,
    'name'     => null,
    'type'     => 'text',
    'error'    => null,
    'required' => false,
    'hint'     => null,
])

<div>
    @if ($label)
        <label
            for="{{ $name }}"
            class="block text-sm font-medium text-tmerc-neutral-700 mb-1"
        >
            {{ $label }}
            @if ($required)
                <span class="text-tmerc-danger">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        @if ($error) aria-invalid="true" @endif
        {{ $attributes->merge(['class' => 'form-input-base ' . ($error ? 'border-tmerc-danger focus:border-tmerc-danger focus:ring-tmerc-danger' : '')]) }}
    />

    @if ($hint && ! $error)
        <p class="mt-1 text-xs text-tmerc-neutral-500">{{ $hint }}</p>
    @endif

    @if ($error)
        <p class="mt-1 text-xs text-tmerc-danger" role="alert">{{ $error }}</p>
    @endif
</div>
