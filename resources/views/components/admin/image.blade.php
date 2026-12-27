@props([
    'label' => 'Gambar',
    'name' => 'image',
    'current' => null,
    'help' => null,
])

@php
    $currentUrl = filled($current) ? \App\Support\Media::url($current) : null;
@endphp

<div class="flex flex-col gap-gutter-xs w-full">
    <span class="font-label text-label-md text-on-surface">{{ $label }}</span>

    @if ($currentUrl)
        <div class="flex flex-wrap items-start gap-3">
            <img src="{{ $currentUrl }}" alt="Pratinjau gambar saat ini" class="w-32 h-20 object-cover rounded border border-outline-variant">
            <label class="inline-flex items-center gap-2 font-body text-body-sm text-error cursor-pointer">
                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="rounded border-outline-variant text-error focus:ring-error">
                <span>Hapus gambar saat ini</span>
            </label>
        </div>
    @endif

    <input
        id="{{ $name }}"
        type="file"
        name="{{ $name }}"
        accept="image/jpeg,image/png,image/webp"
        class="w-full font-body text-body-sm text-on-surface file:mr-3 file:rounded file:border-0 file:bg-primary-container file:px-4 file:py-2 file:font-label file:text-label-md file:text-on-primary hover:file:bg-primary"
    >
    @if ($help)
        <span class="font-body text-body-sm text-on-surface-variant">{{ $help }}</span>
    @endif
    @error($name)
        <span class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>
    @enderror
</div>
