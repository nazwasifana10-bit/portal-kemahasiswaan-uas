@props([
    'label',
    'name',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'help' => null,
    'placeholder' => null,
])

@php
    $hasError = $errors->has($name);
    $inputClass = 'w-full rounded border bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-2 focus:outline-none '
        . ($hasError
            ? 'border-error focus:border-error focus:ring-error/20'
            : 'border-outline-variant focus:border-primary focus:ring-primary/20');
@endphp

<label for="{{ $name }}" class="flex flex-col gap-gutter-xs w-full">
    <span class="font-label text-label-md text-on-surface">
        {{ $label }}
        @if ($required)<span class="text-error" aria-hidden="true">*</span>@endif
    </span>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if ($required) required @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        {{ $attributes->merge(['class' => $inputClass]) }}
    >
    @if ($help)
        <span class="font-body text-body-sm text-on-surface-variant">{{ $help }}</span>
    @endif
    @error($name)
        <span class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>
    @enderror
</label>
