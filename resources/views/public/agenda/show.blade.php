<x-layouts.public
    :title="$event['title']"
    :description="\Illuminate\Support\Str::limit($event['description'], 150)"
>
    <section class="py-8 md:py-12 px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-on-surface-variant">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors duration-state-change">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('agenda.index') }}" class="hover:text-primary transition-colors duration-state-change">Agenda UKM</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-on-surface">{{ $event['title'] }}</li>
                </ol>
            </nav>

            <article class="rounded-lg bg-surface-container-lowest border border-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    @if ($event['club'])
                        <a href="{{ $event['club']['url'] }}" class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm hover:opacity-90 transition-opacity duration-state-change">
                            {{ $event['club']['name'] }}
                        </a>
                    @endif
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-variant text-primary font-label text-label-sm">Terjadwal</span>
                </div>

                <h1 class="font-headline text-headline-md sm:text-headline-lg text-primary text-balance">{{ $event['title'] }}</h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm p-gutter-md rounded bg-surface-container-low border border-outline-variant">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary" aria-hidden="true">calendar_today</span>
                        <div>
                            <p class="font-label text-label-sm text-on-surface-variant">Tanggal &amp; Waktu</p>
                            <p class="font-mono text-mono-md text-on-surface tabular-nums">{{ $event['date_long'] }}, {{ $event['time_range'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary" aria-hidden="true">location_on</span>
                        <div>
                            <p class="font-label text-label-sm text-on-surface-variant">Lokasi</p>
                            <p class="font-body text-body-md text-on-surface">{{ $event['location'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-title-md text-primary">Deskripsi Kegiatan</h2>
                    <div class="flex flex-col gap-gutter-md font-body text-body-lg text-on-surface text-pretty max-w-prose">
                        @forelse ($event['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @empty
                            <p class="text-on-surface-variant">Deskripsi kegiatan belum diisi.</p>
                        @endforelse
                    </div>
                </div>

                <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                    @if ($event['club'])
                        <a href="{{ $event['club']['url'] }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1.5 transition-colors duration-state-change">
                            <span>Lihat Profil UKM Penyelenggara</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    @endif
                    <a href="{{ route('agenda.index') }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1.5 transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Agenda UKM</span>
                    </a>
                </div>
            </article>

            @if (count($related) > 0)
                <section aria-label="Agenda lainnya" class="flex flex-col gap-gutter-lg pt-gutter-md">
                    <x-section-title
                        title="Agenda lainnya"
                        description="Kegiatan lain dari UKM penyelenggara."
                    />
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                        @foreach ($related as $item)
                            <article class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-md flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $item['date_short'] }}</span>
                                    <span class="font-label text-label-sm text-secondary">{{ $item['time_range'] }}</span>
                                </div>
                                <h3 class="font-headline text-title-md text-primary">
                                    <a href="{{ $item['url'] }}" class="hover:text-secondary transition-colors duration-state-change">{{ $item['title'] }}</a>
                                </h3>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $item['location'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>
</x-layouts.public>
