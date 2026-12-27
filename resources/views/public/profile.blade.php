<x-layouts.public
    title="Profil"
    description="Profil, visi, dan misi Bidang Kemahasiswaan Politeknik Negeri Banjarmasin."
>
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-prose flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Profil</span>
                <h1 class="font-headline text-headline-lg text-primary text-balance">Bidang Kemahasiswaan Politeknik Negeri Banjarmasin</h1>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                    Pusat informasi, pembinaan, dan layanan kemahasiswaan yang mendukung pengembangan potensi akademik serta nonakademik mahasiswa vokasi.
                </p>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <x-section-title
                eyebrow="Visi & Misi"
                title="Arah pengembangan kemahasiswaan Poliban"
                description="Komitmen kami dalam membina mahasiswa yang berkarakter, mandiri, dan berdaya saing."
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <div class="lg:col-span-5 rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-headline-md text-secondary" aria-hidden="true">visibility</span>
                        <h3 class="font-headline text-title-lg text-primary">Visi</h3>
                    </div>
                    <p class="font-body text-body-lg text-on-surface text-pretty">{{ $vision ?: 'Visi belum diisi.' }}</p>
                </div>

                <div class="lg:col-span-7 rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-headline-md text-secondary" aria-hidden="true">flag</span>
                        <h3 class="font-headline text-title-lg text-primary">Misi</h3>
                    </div>
                    @if (count($missions) > 0)
                        <ol class="flex flex-col gap-gutter-sm">
                            @foreach ($missions as $mission)
                                <li class="flex items-start gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-secondary-container text-on-secondary-container font-mono text-label-sm tabular-nums shrink-0">{{ $loop->iteration }}</span>
                                    <p class="font-body text-body-md text-on-surface-variant">{{ $mission }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="font-body text-body-md text-on-surface-variant">Misi belum diisi.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-low border-t border-outline-variant">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low">
                    <img
                        src="{{ $leadership['image_url'] }}"
                        alt="Wakil Direktur III Bidang Kemahasiswaan Politeknik Negeri Banjarmasin"
                        loading="lazy"
                        class="w-full h-80 lg:h-96 object-cover object-top"
                    >
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">{{ $leadership['eyebrow'] }}</span>
                <h2 class="font-headline text-headline-lg text-primary text-balance">{{ $leadership['headline'] }}</h2>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">
                    &ldquo;{{ $leadership['quote'] }}&rdquo;
                </p>
                <p class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
                    {{ $leadership['body'] }}
                </p>
                <div class="pt-gutter-md border-t border-outline-variant flex flex-col gap-1">
                    <span class="font-headline text-title-lg text-primary">{{ $leadership['name'] }}</span>
                    <span class="font-body text-body-md text-on-surface-variant">{{ $leadership['role'] }}</span>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
