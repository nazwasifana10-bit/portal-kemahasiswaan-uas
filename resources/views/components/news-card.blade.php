@props([
    'news',
])

<article class="h-full flex flex-col rounded-md bg-surface-container-lowest border border-outline-variant overflow-hidden shadow-sm">
    <a href="{{ $news['url'] }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
        <img
            src="{{ $news['image_url'] }}"
            alt="{{ $news['image_alt'] }}"
            loading="lazy"
            class="w-full h-48 object-cover transition-transform duration-surface-enter ease-surface-enter hover:scale-[1.02]"
        >
    </a>
    <div class="p-gutter-lg flex flex-col justify-between flex-1 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between gap-2">
                <x-badge :variant="$news['category'] === 'Prestasi' ? 'highlight' : 'status'">{{ $news['category'] }}</x-badge>
                <time datetime="{{ $news['date'] }}" class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $news['date_short'] }}</time>
            </div>
            <h3 class="font-headline text-title-lg text-on-surface">
                <a href="{{ $news['url'] }}" class="hover:text-primary transition-colors duration-state-change">{{ $news['title'] }}</a>
            </h3>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $news['excerpt'] }}</p>
        </div>
        <a href="{{ $news['url'] }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1 transition-colors duration-state-change">
            <span>Baca Selengkapnya</span>
            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
