@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'route' => 'study-programs', 'active' => request()->routeIs('study-programs')],
        ['label' => 'Fasilitas', 'route' => 'facilities', 'active' => request()->routeIs('facilities')],
        ['label' => 'Berita & Pengumuman', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
        ['label' => 'Direktori UKM', 'route' => 'clubs.index', 'active' => request()->routeIs('clubs.*')],
        ['label' => 'Agenda UKM', 'route' => 'agenda.index', 'active' => request()->routeIs('agenda.*')],
    ];
@endphp

{{-- Top utility bar --}}
<div class="bg-primary text-on-primary py-2 px-gutter-md md:px-page-margin">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-gutter-md">
        <p class="font-body text-body-sm text-on-primary-container truncate">
            <span class="hidden sm:inline">Portal Resmi Bidang Kemahasiswaan Politeknik Negeri Banjarmasin</span>
            <span class="sm:hidden">Kemahasiswaan Poliban</span>
        </p>
        <div class="flex shrink-0 items-center gap-gutter-md sm:gap-gutter-lg">
            <a href="{{ route('profile') }}" class="font-label text-label-sm text-on-primary hover:text-secondary-container transition-colors duration-state-change">Visi &amp; Misi</a>
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary-container hover:underline">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">admin_panel_settings</span>
                    <span class="hidden sm:inline">Portal Admin</span>
                </a>
            @endif
        </div>
    </div>
</div>

{{-- Main navbar --}}
<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
    class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant shadow-sm"
>
    <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin h-20 flex items-center justify-between gap-gutter-md lg:gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
            <div class="w-11 h-11 rounded bg-primary-container text-secondary-container flex items-center justify-center font-headline text-title-lg border-2 border-secondary-container">
                PB
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-md text-primary leading-tight">Kemahasiswaan Poliban</span>
                <span class="font-body text-body-sm text-on-surface-variant">Politeknik Negeri Banjarmasin</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="font-label text-label-lg py-2 transition-colors duration-state-change {{ $item['active'] ? 'text-primary border-b-2 border-secondary-container' : 'text-on-surface-variant hover:text-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm">
            <a href="{{ route('news.index') }}" class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded bg-secondary-container text-on-secondary-container font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
                Jelajahi Berita
            </a>

            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant bg-surface-container-lowest text-primary hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true" x-show="!open">menu</span>
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true" x-show="open" x-cloak>close</span>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <nav
        id="mobile-nav"
        aria-label="Navigasi Mobile"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-surface-exit duration-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden border-t border-outline-variant bg-surface-container-lowest px-gutter-md py-gutter-md"
    >
        <div class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="open = false"
                    @if ($item['active']) aria-current="page" @endif
                    class="rounded px-3 py-2.5 font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-surface-container-low text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a
                href="{{ route('news.index') }}"
                @click="open = false"
                class="mt-2 inline-flex items-center justify-center px-4 py-2.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change"
            >
                Jelajahi Berita
            </a>
        </div>
    </nav>
</header>
