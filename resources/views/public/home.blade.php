<x-layouts.public
    title="Beranda"
    description="Portal resmi Bidang Kemahasiswaan Politeknik Negeri Banjarmasin: berita, pengumuman, program studi, dan fasilitas kampus."
>
    {{-- Hero Slider --}}
    @if (count($heroSlides) > 0)
        <section
            aria-label="Sorotan Utama"
            class="bg-primary-container text-on-primary relative overflow-hidden"
            x-data="heroSlider({{ Illuminate\Support\Js::from($heroSlides) }})"
        >
            <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                    <span role="status" class="inline-flex self-start items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">
                        <span x-text="slides[current].badge">{{ $heroSlides[0]['badge'] }}</span>
                    </span>
                    <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-primary text-balance" x-text="slides[current].title">
                        {{ $heroSlides[0]['title'] }}
                    </h1>
                    <p class="font-body text-body-lg text-on-primary-container text-pretty max-w-prose" x-text="slides[current].description">
                        {{ $heroSlides[0]['description'] }}
                    </p>

                    <div class="flex flex-wrap items-center gap-gutter-md pt-2">
                        <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center px-5 py-3 rounded bg-secondary-container text-on-secondary-container font-label text-label-lg hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary transition-colors duration-state-change ease-state-change">
                            Baca Berita Terbaru
                        </a>
                        <a href="{{ route('profile') }}" class="inline-flex items-center justify-center px-5 py-3 rounded border border-on-primary-container text-on-primary font-label text-label-lg hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary-container transition-colors duration-state-change ease-state-change">
                            Profil Kemahasiswaan
                        </a>
                    </div>

                    <div class="flex items-center gap-gutter-md pt-4">
                        <button
                            type="button"
                            @click="prev()"
                            aria-label="Slide sebelumnya"
                            class="w-9 h-9 rounded-full border border-on-primary-container/50 flex items-center justify-center text-on-primary hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary-container transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                        </button>

                        <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                            <template x-for="(slide, index) in slides" :key="index">
                                <button
                                    type="button"
                                    role="tab"
                                    @click="go(index)"
                                    :aria-label="'Slide ' + (index + 1)"
                                    :aria-selected="current === index ? 'true' : 'false'"
                                    :class="current === index ? 'w-8 bg-secondary-container' : 'w-2.5 bg-on-primary-container/50 hover:bg-on-primary-container'"
                                    class="h-2 rounded-full transition-colors duration-state-change"
                                ></button>
                            </template>
                        </div>

                        <button
                            type="button"
                            @click="next()"
                            aria-label="Slide berikutnya"
                            class="w-9 h-9 rounded-full border border-on-primary-container/50 flex items-center justify-center text-on-primary hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary-container transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="rounded-lg overflow-hidden border-2 border-secondary-container/40 shadow-md bg-primary">
                        <img
                            :src="slides[current].image_url"
                            :alt="slides[current].image_alt"
                            src="{{ $heroSlides[0]['image_url'] }}"
                            alt="{{ $heroSlides[0]['image_alt'] }}"
                            class="w-full h-64 sm:h-80 lg:h-96 object-cover"
                        >
                    </div>
                </div>
            </div>
        </section>
    @else
        <section aria-label="Sorotan Utama" class="bg-primary-container text-on-primary">
            <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-12 lg:py-16">
                <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-primary text-balance">
                    Portal Kemahasiswaan Politeknik Negeri Banjarmasin
                </h1>
                <p class="font-body text-body-lg text-on-primary-container text-pretty max-w-prose pt-4">
                    Pusat informasi resmi kegiatan kemahasiswaan, beasiswa, unit kegiatan mahasiswa, serta layanan pengembangan karier.
                </p>
            </div>
        </section>
    @endif

    {{-- Sambutan Pimpinan --}}
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-lowest border-b border-outline-variant">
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

    {{-- Berita & Pengumuman --}}
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                    <x-section-title
                        title="Berita Kemahasiswaan"
                        description="Liputan prestasi, kegiatan mahasiswa, dan informasi kampus terkini."
                    />
                    <a href="{{ route('news.index') }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1 shrink-0 transition-colors duration-state-change">
                        <span>Semua Berita</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                @if (count($latestNews) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($latestNews as $item)
                            <x-news-card :news="$item" />
                        @endforeach
                    </div>
                @else
                    <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg font-body text-body-md text-on-surface-variant">
                        Belum ada berita yang diterbitkan.
                    </div>
                @endif
            </div>

            <aside aria-label="Pengumuman Resmi" class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-headline-md text-secondary" aria-hidden="true">campaign</span>
                        <x-section-title title="Pengumuman" description="Edaran dan jadwal penting." />
                    </div>
                    <a href="{{ route('news.index') }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1 shrink-0 transition-colors duration-state-change">
                        <span>Semua</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @forelse ($announcements as $announcement)
                        <a
                            href="{{ route('news.show', $announcement['slug']) }}"
                            class="flex flex-col rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-md gap-gutter-xs hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <x-badge :variant="$announcement['highlight'] ? 'highlight' : 'status'">{{ $announcement['category'] }}</x-badge>
                                <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $announcement['date_short'] }}</span>
                            </div>
                            <h3 class="font-headline text-title-md text-primary">{{ $announcement['title'] }}</h3>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $announcement['excerpt'] }}</p>
                        </a>
                    @empty
                        <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-md font-body text-body-sm text-on-surface-variant">
                            Belum ada pengumuman terbaru.
                        </div>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-low border-y border-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <x-section-title
                    title="Program Studi Politeknik Negeri Banjarmasin"
                    description="Jurusan unggulan pendidikan vokasi Diploma 3 dan Sarjana Terapan yang berorientasi industri."
                />
                <a href="{{ route('study-programs') }}" class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1 shrink-0 transition-colors duration-state-change">
                    <span>Semua Program Studi</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if (count($studyProgramGroups) > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($studyProgramGroups as $group)
                        <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">{{ $group['icon'] }}</span>
                                <span class="font-mono text-mono-md text-secondary tabular-nums">{{ $group['degree'] }}</span>
                            </div>
                            <h3 class="font-headline text-title-lg text-on-surface">{{ $group['name'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $group['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg font-body text-body-md text-on-surface-variant">
                    Data program studi belum tersedia.
                </div>
            @endif
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-lowest">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <x-section-title
                    title="Fasilitas Kemahasiswaan & Penunjang"
                    description="Poliban menyediakan sarana modern untuk mendukung aktivitas organisasi, olahraga, riset terapan, dan kesejahteraan mahasiswa."
                />
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-2">
                    @foreach ($facilities as $facility)
                        <li class="flex items-start gap-3 p-3 rounded bg-surface-container-low border border-outline-variant">
                            <span class="material-symbols-outlined text-primary shrink-0" aria-hidden="true">{{ $facility['icon'] }}</span>
                            <div>
                                <p class="font-title text-title-sm text-on-surface">{{ $facility['name'] }}</p>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $facility['description'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="pt-2">
                    <a href="{{ route('facilities') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change ease-state-change">
                        <span>Lihat Semua Fasilitas</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-outline-variant shadow-sm">
                    <img
                        src="{{ $facilities[0]['image_url'] ?? asset('images/fasilitas_auditorium.jpg') }}"
                        alt="Auditorium dan Student Center Politeknik Negeri Banjarmasin"
                        loading="lazy"
                        class="w-full h-64 lg:h-80 object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-low border-t border-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <x-section-title
                title="Testimoni Mahasiswa & Alumni"
                description="Pengalaman nyata berkembang bersama organisasi kemahasiswaan Poliban."
            />

            @if (count($testimonials) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($testimonials as $testimonial)
                        <blockquote class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md">
                            <p class="font-body text-body-lg text-on-surface text-pretty">
                                &ldquo;{{ $testimonial['quote'] }}&rdquo;
                            </p>
                            <footer class="flex items-center gap-3 pt-gutter-sm border-t border-outline-variant">
                                <div class="w-10 h-10 rounded-full bg-primary-container text-secondary-container flex items-center justify-center font-headline text-title-sm shrink-0">
                                    {{ $testimonial['initials'] }}
                                </div>
                                <div>
                                    <p class="font-title text-title-sm text-primary">{{ $testimonial['name'] }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">{{ $testimonial['role'] }}</p>
                                </div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            @else
                <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg font-body text-body-md text-on-surface-variant">
                    Belum ada testimoni.
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
