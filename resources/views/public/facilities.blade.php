<x-layouts.public
    title="Fasilitas"
    description="Fasilitas kemahasiswaan dan penunjang di Politeknik Negeri Banjarmasin."
>
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Fasilitas</span>
                <h1 class="font-headline text-headline-lg text-primary text-balance">Fasilitas Kemahasiswaan &amp; Penunjang</h1>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
                    Poliban menyediakan sarana modern untuk mendukung aktivitas organisasi, olahraga, riset terapan, dan kesejahteraan mahasiswa.
                </p>
            </div>
            <div class="lg:col-span-5">
                <div class="rounded-lg overflow-hidden border border-outline-variant shadow-sm">
                    <img
                        src="{{ asset('images/fasilitas_auditorium.jpg') }}"
                        alt="Auditorium dan Student Center Politeknik Negeri Banjarmasin"
                        class="w-full h-56 sm:h-64 object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <x-section-title
                    title="Sarana pendukung kegiatan mahasiswa"
                    description="Fasilitas yang dapat dimanfaatkan oleh seluruh mahasiswa dan Unit Kegiatan Mahasiswa."
                />
                <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ count($facilities) }} fasilitas</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article class="h-full rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-secondary-container">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $facility['icon'] }}</span>
                        </span>
                        <h2 class="font-headline text-title-lg text-on-surface">{{ $facility['name'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $facility['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
