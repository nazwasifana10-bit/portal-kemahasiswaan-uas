@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();

    $mainLinks = [
        [
            'label' => 'Dashboard',
            'route' => 'admin.dashboard',
            'icon' => 'dashboard',
            'active' => request()->routeIs('admin.dashboard'),
        ],
        [
            'label' => 'Berita',
            'route' => 'admin.berita.index',
            'icon' => 'newspaper',
            'active' => request()->routeIs('admin.berita.*'),
        ],
        [
            'label' => 'Pengumuman',
            'route' => 'admin.pengumuman.index',
            'icon' => 'campaign',
            'active' => request()->routeIs('admin.pengumuman.*'),
        ],
    ];

    $moduleLinks = [];

    if ($isAdmin) {
        $moduleLinks = [
            [
                'label' => 'Hero Slider',
                'route' => 'admin.hero-slides.index',
                'icon' => 'view_carousel',
                'active' => request()->routeIs('admin.hero-slides.*'),
            ],
            [
                'label' => 'Halaman (Sambutan & Visi-Misi)',
                'route' => 'admin.pages.index',
                'icon' => 'description',
                'active' => request()->routeIs('admin.pages.*'),
            ],
            [
                'label' => 'Program Studi',
                'route' => 'admin.study-programs.index',
                'icon' => 'school',
                'active' => request()->routeIs('admin.study-programs.*'),
            ],
            [
                'label' => 'Fasilitas Kampus',
                'route' => 'admin.facilities.index',
                'icon' => 'apartment',
                'active' => request()->routeIs('admin.facilities.*'),
            ],
            [
                'label' => 'Testimoni',
                'route' => 'admin.testimonials.index',
                'icon' => 'format_quote',
                'active' => request()->routeIs('admin.testimonials.*'),
            ],
            [
                'label' => 'Tautan Sistem',
                'route' => 'admin.site-links.index',
                'icon' => 'link',
                'active' => request()->routeIs('admin.site-links.*'),
            ],
            [
                'label' => 'UKM',
                'route' => 'admin.clubs.index',
                'icon' => 'groups',
                'active' => request()->routeIs('admin.clubs.*'),
            ],
            [
                'label' => 'Kegiatan UKM',
                'route' => 'admin.club-events.index',
                'icon' => 'event',
                'active' => request()->routeIs('admin.club-events.*'),
            ],
            [
                'label' => 'Manajemen Pengguna',
                'route' => 'admin.users.index',
                'icon' => 'manage_accounts',
                'active' => request()->routeIs('admin.users.*'),
            ],
        ];
    }
@endphp

<div class="flex flex-col flex-1 min-h-full">
    <div class="flex items-center gap-3 px-4 py-5 border-b border-on-primary-container/20">
        <div class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center font-headline text-title-md shrink-0">
            PB
        </div>
        <div class="flex flex-col">
            <span class="font-headline text-title-sm text-on-primary leading-tight">Admin Poliban</span>
            <span class="font-body text-body-sm text-on-primary-container">Kemahasiswaan</span>
        </div>
    </div>

    <nav class="p-gutter-md flex flex-col gap-1 flex-1" aria-label="Navigasi Admin">
        <span class="px-3 py-1.5 font-label text-label-sm text-on-primary-container uppercase tracking-wider">Menu Utama</span>
        @foreach ($mainLinks as $link)
            <a
                href="{{ route($link['route']) }}"
                @if ($link['active']) aria-current="page" @endif
                class="flex items-center gap-3 px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change {{ $link['active'] ? 'bg-secondary-container text-on-secondary-container' : 'text-on-primary-container hover:bg-primary hover:text-on-primary' }}"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $link['icon'] }}</span>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach

        @if ($isAdmin)
            <span class="px-3 pt-4 pb-1.5 font-label text-label-sm text-on-primary-container uppercase tracking-wider">Modul Portal</span>
            @foreach ($moduleLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @if ($link['active']) aria-current="page" @endif
                    class="flex items-center gap-3 px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change {{ $link['active'] ? 'bg-secondary-container text-on-secondary-container' : 'text-on-primary-container hover:bg-primary hover:text-on-primary' }}"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $link['icon'] }}</span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        @endif
    </nav>

    <div class="p-gutter-md border-t border-on-primary-container/20 flex flex-col gap-2">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2 rounded text-on-primary-container hover:bg-primary hover:text-on-primary font-body text-body-md transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
            <span>Lihat Portal Publik</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded text-secondary-container hover:bg-primary font-label text-label-lg transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary-container">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>
