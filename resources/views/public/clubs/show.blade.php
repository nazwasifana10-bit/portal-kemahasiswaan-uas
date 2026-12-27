<x-layouts.public
    :title="$club['name']"
    :description="$club['description']"
>
    <section class="py-8 md:py-12 px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-on-surface-variant">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors duration-state-change">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('clubs.index') }}" class="hover:text-primary transition-colors duration-state-change">Direktori UKM</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-on-surface">{{ $club['name'] }}</li>
                </ol>
            </nav>

            <article class="rounded-lg bg-surface-container-lowest border border-outline-variant overflow-hidden shadow-sm">
                @if ($club['image_url'])
                    <img src="{{ $club['image_url'] }}" alt="{{ $club['name'] }}" class="w-full h-56 sm:h-72 object-cover">
                @endif
                <div class="p-gutter-md sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <x-badge variant="highlight">{{ $club['field'] }}</x-badge>
                    <h1 class="font-headline text-headline-md sm:text-headline-lg text-primary text-balance">{{ $club['name'] }}</h1>
                    <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">{{ $club['description'] }}</p>
                </div>
            </article>

            <section aria-label="Kegiatan UKM" class="flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-end justify-between gap-gutter-sm">
                    <x-section-title
                        title="Daftar Kegiatan UKM"
                        description="Agenda kegiatan yang diselenggarakan oleh {{ $club['name'] }}."
                    />
                    <a href="{{ route('agenda.index', ['ukm' => $club['slug']]) }}" class="font-label text-label-md text-secondary hover:underline">
                        Lihat Semua Agenda
                    </a>
                </div>

                @if (count($events) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($events as $event)
                            <article class="rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md shadow-sm flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Terjadwal</span>
                                    <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $event['date_short'] }}</span>
                                </div>
                                <h3 class="font-headline text-title-md text-primary">{{ $event['title'] }}</h3>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $event['location'] }}</p>
                                <div class="pt-gutter-xs border-t border-outline-variant flex items-center justify-between gap-2">
                                    <span class="font-label text-label-sm text-on-surface-variant">{{ $event['time_range'] }}</span>
                                    <a href="{{ $event['url'] }}" class="font-label text-label-md text-primary hover:text-secondary inline-flex items-center gap-1">
                                        <span>Detail Agenda</span>
                                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg font-body text-body-md text-on-surface-variant">
                        Belum ada kegiatan terjadwal untuk UKM ini.
                    </div>
                @endif
            </section>

            <div class="pt-gutter-md border-t border-outline-variant">
                <a href="{{ route('clubs.index') }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1.5 transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Direktori UKM</span>
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
