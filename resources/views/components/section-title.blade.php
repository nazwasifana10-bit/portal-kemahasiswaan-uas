@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-xs max-w-prose']) }}>
    @if ($eyebrow)
        <span class="font-label text-label-md text-secondary uppercase tracking-wider">{{ $eyebrow }}</span>
    @endif
    <h2 class="font-headline text-headline-md text-primary text-balance">{{ $title }}</h2>
    @if ($description)
        <p class="font-body text-body-md text-on-surface-variant">{{ $description }}</p>
    @endif
</div>
