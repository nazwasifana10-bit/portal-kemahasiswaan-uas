@props([
    'label',
    'name',
    'checked' => false,
    'help' => null,
])

<input type="hidden" name="{{ $name }}" value="0">

<label for="{{ $name }}" class="inline-flex items-start gap-2.5 cursor-pointer">
    <input
        id="{{ $name }}"
        type="checkbox"
        name="{{ $name }}"
        value="1"
        @checked(old($name, $checked))
        class="mt-0.5 rounded border-outline-variant text-primary focus:ring-primary"
    >
    <span class="flex flex-col">
        <span class="font-label text-label-md text-on-surface">{{ $label }}</span>
        @if ($help)
            <span class="font-body text-body-sm text-on-surface-variant">{{ $help }}</span>
        @endif
    </span>
</label>
@error($name)
    <span class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>
@enderror
