<x-layouts.public
    title="Berita & Pengumuman"
    description="Berita, prestasi, dan pengumuman resmi Kemahasiswaan Politeknik Negeri Banjarmasin."
>
    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm max-w-prose">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Informasi</span>
                <h1 class="font-headline text-headline-lg text-primary text-balance">Berita &amp; Pengumuman Kemahasiswaan</h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Cari berita dan pengumuman berdasarkan kata kunci atau saring berdasarkan kategori.
                </p>
            </div>

            <form action="{{ route('news.index') }}" method="GET" role="search" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
                <label for="news-search" class="sr-only">Cari berita</label>
                <div class="relative flex items-center w-full sm:max-w-sm">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input
                        id="news-search"
                        type="search"
                        name="q"
                        value="{{ $query }}"
                        placeholder="Cari judul berita..."
                        class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                    >
                </div>

                <label for="news-category" class="sr-only">Filter kategori</label>
                <select
                    id="news-category"
                    name="kategori"
                    class="rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                >
                    <option value="Semua" @selected($activeCategory === '' || $activeCategory === 'Semua')>Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary-container transition-colors duration-state-change ease-state-change"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    <span>Cari</span>
                </button>

                @if ($query !== '' || ($activeCategory !== '' && $activeCategory !== 'Semua'))
                    <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change ease-state-change">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </section>

    <section class="py-12 md:py-section px-gutter-md md:px-page-margin bg-surface">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-title-lg text-primary">
                    @if ($query !== '' || ($activeCategory !== '' && $activeCategory !== 'Semua'))
                        Hasil pencarian
                    @else
                        Daftar artikel
                    @endif
                </h2>
                <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ count($news) }} dari {{ $totalNews }} artikel</span>
            </div>

            @if (count($news) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($news as $item)
                        <x-news-card :news="$item" />
                    @endforeach
                </div>
                <div class="pt-2">
                    {{ $news->links() }}
                </div>
            @else
                <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col items-center text-center gap-gutter-sm py-12">
                    <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">search_off</span>
                    <h2 class="font-headline text-title-lg text-on-surface">Berita tidak ditemukan</h2>
                    <p class="font-body text-body-md text-on-surface-variant max-w-prose">
                        Tidak ada artikel yang cocok dengan kata kunci atau kategori yang dipilih. Coba kata kunci lain atau tampilkan semua berita.
                    </p>
                    <a href="{{ route('news.index') }}" class="mt-2 inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary-container transition-colors duration-state-change ease-state-change">
                        Tampilkan Semua Berita
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
