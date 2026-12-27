<x-layouts.public
    title="Agenda Kegiatan UKM"
    description="Jadwal resmi kegiatan, seminar, latihan gabungan, dan kompetisi Unit Kegiatan Mahasiswa Poliban."
>
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm max-w-prose">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Kemahasiswaan</span>
                <h1 class="font-headline text-headline-lg text-primary text-balance">Agenda Kegiatan UKM</h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Jadwal resmi kegiatan, seminar, latihan gabungan, dan kompetisi Unit Kegiatan Mahasiswa Poliban.
                </p>
            </div>

            <form action="{{ route('agenda.index') }}" method="GET" role="search" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm w-full lg:w-auto">
                <label for="agenda-search" class="sr-only">Cari kegiatan</label>
                <div class="relative flex items-center w-full sm:w-64">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input id="agenda-search" type="search" name="q" value="{{ $query }}" placeholder="Cari kegiatan..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>

                <label for="agenda-ukm-filter" class="sr-only">Filter UKM</label>
                <select id="agenda-ukm-filter" name="ukm" class="rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    <option value="">Semua UKM</option>
                    @foreach ($clubs as $club)
                        <option value="{{ $club->slug }}" @selected($activeClub === $club->slug)>{{ $club->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    <span>Cari</span>
                </button>

                @if ($query !== '' || ($activeClub !== '' && $activeClub !== 'Semua'))
                    <a href="{{ route('agenda.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </section>

    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-title-lg text-primary">Jadwal Kegiatan</h2>
                <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $events->total() }} agenda</span>
            </div>

            @if ($events->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($events as $event)
                        <article class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-md flex flex-col sm:flex-row items-start sm:items-center gap-gutter-md hover:border-primary transition-colors duration-state-change">
                            <div class="w-16 h-16 rounded bg-primary-container text-on-primary flex flex-col items-center justify-center shrink-0">
                                <span class="font-headline text-title-lg leading-none tabular-nums">{{ $event['day'] }}</span>
                                <span class="font-label text-label-sm text-secondary-container uppercase">{{ $event['month_short'] }}</span>
                            </div>
                            <div class="flex flex-col gap-1 flex-1 min-w-0">
                                <span class="font-label text-label-sm text-secondary uppercase">{{ $event['club']['name'] ?? 'Kemahasiswaan' }}</span>
                                <h3 class="font-headline text-title-md text-primary">
                                    <a href="{{ $event['url'] }}" class="hover:text-secondary transition-colors duration-state-change">{{ $event['title'] }}</a>
                                </h3>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $event['location'] }} &bull; {{ $event['time_range'] }}</p>
                            </div>
                            <a href="{{ $event['url'] }}" aria-label="Detail agenda {{ $event['title'] }}" class="inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant bg-surface-container-lowest text-primary hover:bg-surface-container-low shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </article>
                    @endforeach
                </div>
                <div class="pt-2">
                    {{ $events->links() }}
                </div>
            @else
                <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col items-center text-center gap-gutter-sm py-12">
                    <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">event_busy</span>
                    <h2 class="font-headline text-title-lg text-on-surface">Belum ada agenda</h2>
                    <p class="font-body text-body-md text-on-surface-variant max-w-prose">
                        Tidak ada kegiatan UKM yang cocok dengan pencarian atau filter yang dipilih.
                    </p>
                    <a href="{{ route('agenda.index') }}" class="mt-2 inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary">
                        Tampilkan Semua Agenda
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
