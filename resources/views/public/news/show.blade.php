<x-layouts.public
    :title="$article['title']"
    :description="$article['excerpt']"
>
    <section class="py-8 md:py-12 px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-on-surface-variant">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors duration-state-change">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-primary transition-colors duration-state-change">Berita &amp; Pengumuman</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-on-surface">{{ $article['title'] }}</li>
                </ol>
            </nav>

            <article class="rounded-lg bg-surface-container-lowest border border-outline-variant overflow-hidden shadow-sm">
                <img
                    src="{{ $article['image_url'] }}"
                    alt="{{ $article['image_alt'] }}"
                    class="w-full h-64 sm:h-80 lg:h-96 object-cover"
                >
                <div class="p-gutter-md sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-md">
                        <x-badge :variant="$article['category'] === 'Prestasi' ? 'highlight' : 'status'">{{ $article['category'] }}</x-badge>
                        <time datetime="{{ $article['date'] }}" class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $article['date_long'] }}</time>
                        <span class="font-body text-body-sm text-on-surface-variant">&bull; Ditulis oleh {{ $article['author'] }}</span>
                    </div>

                    <h1 class="font-headline text-headline-md sm:text-headline-lg text-primary text-balance">{{ $article['title'] }}</h1>

                    <div class="flex flex-col gap-gutter-md font-body text-body-lg text-on-surface text-pretty max-w-prose">
                        @foreach ($article['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="pt-gutter-md border-t border-outline-variant">
                        <a href="{{ route('news.index') }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1.5 transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar Berita</span>
                        </a>
                    </div>
                </div>
            </article>

            @if (count($related) > 0)
                <section aria-label="Berita lainnya" class="flex flex-col gap-gutter-lg pt-gutter-md">
                    <x-section-title
                        title="Berita lainnya"
                        description="Artikel lain dari Kemahasiswaan Poliban."
                    />
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                        @foreach ($related as $item)
                            <x-news-card :news="$item" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>
</x-layouts.public>
