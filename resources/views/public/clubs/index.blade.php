<x-layouts.public
    title="Direktori UKM"
    description="Direktori Unit Kegiatan Mahasiswa Politeknik Negeri Banjarmasin: cari UKM berdasarkan nama atau bidang minat."
>
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm max-w-prose">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Kemahasiswaan</span>
                <h1 class="font-headline text-headline-lg text-primary text-balance">Direktori Unit Kegiatan Mahasiswa (UKM)</h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Cari UKM berdasarkan nama atau bidang minat, lalu klik kartu untuk melihat profil dan daftar kegiatannya.
                </p>
            </div>

            <form action="{{ route('clubs.index') }}" method="GET" role="search" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm w-full lg:w-auto">
                <label for="ukm-search" class="sr-only">Cari nama UKM</label>
                <div class="relative flex items-center w-full sm:w-72">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input id="ukm-search" type="search" name="q" value="{{ $query }}" placeholder="Cari nama UKM..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>

                <label for="ukm-bidang" class="sr-only">Filter bidang UKM</label>
                <select id="ukm-bidang" name="bidang" class="rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    <option value="">Semua Bidang</option>
                    @foreach ($fields as $field)
                        <option value="{{ $field }}" @selected($activeField === $field)>{{ $field }}</option>
                    @endforeach
                </select>

                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    <span>Cari</span>
                </button>

                @if ($query !== '' || ($activeField !== '' && $activeField !== 'Semua'))
                    <a href="{{ route('clubs.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </section>

    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-title-lg text-primary">Daftar UKM Terdaftar</h2>
                <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $clubs->total() }} dari {{ $totalClubs }} UKM</span>
            </div>

            @if ($clubs->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($clubs as $club)
                        <article class="h-full rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-primary transition-colors duration-state-change">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <x-badge variant="highlight">{{ $club->field }}</x-badge>
                                    <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $club->events_count }} Kegiatan</span>
                                </div>
                                <h3 class="font-headline text-title-lg text-primary">{{ $club->name }}</h3>
                                <p class="font-body text-body-md text-on-surface-variant">{{ $club->description }}</p>
                            </div>
                            <a href="{{ route('clubs.show', $club->slug) }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1 transition-colors duration-state-change">
                                <span>Lihat Detail &amp; Kegiatan</span>
                                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                            </a>
                        </article>
                    @endforeach
                </div>
                <div class="pt-2">
                    {{ $clubs->links() }}
                </div>
            @else
                <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col items-center text-center gap-gutter-sm py-12">
                    <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">groups</span>
                    <h2 class="font-headline text-title-lg text-on-surface">UKM tidak ditemukan</h2>
                    <p class="font-body text-body-md text-on-surface-variant max-w-prose">
                        Tidak ada Unit Kegiatan Mahasiswa yang cocok dengan pencarian atau bidang yang dipilih.
                    </p>
                    <a href="{{ route('clubs.index') }}" class="mt-2 inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary">
                        Tampilkan Semua UKM
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
