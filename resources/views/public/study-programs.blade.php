<x-layouts.public
    title="Program Studi"
    description="Daftar program studi Diploma 3 dan Sarjana Terapan Politeknik Negeri Banjarmasin."
>
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-prose flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Akademik</span>
                <h1 class="font-headline text-headline-lg text-primary text-balance">Program Studi Politeknik Negeri Banjarmasin</h1>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                    Program pendidikan vokasi Diploma 3 dan Sarjana Terapan yang dirancang untuk memenuhi kebutuhan Dunia Usaha dan Dunia Industri.
                </p>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <x-section-title
                    title="Daftar program studi"
                    description="Pilih program studi untuk melihat gambaran kompetensi lulusan."
                />
                <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ count($programs) }} program studi</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <article class="h-full rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded bg-surface-container-low text-primary">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $program['icon'] }}</span>
                            </span>
                            <span class="font-mono text-mono-md text-secondary tabular-nums">{{ $program['degree'] }}</span>
                        </div>
                        <h2 class="font-headline text-title-lg text-on-surface">{{ $program['name'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant flex-1">{{ $program['description'] }}</p>
                        <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-2">
                            <span class="font-body text-body-sm text-on-surface-variant">Akreditasi</span>
                            <x-badge variant="success">{{ $program['accreditation'] }}</x-badge>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
