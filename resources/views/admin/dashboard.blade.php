<x-layouts.admin title="Dashboard">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-secondary uppercase tracking-wider">Dashboard</span>
            <h1 class="font-headline text-headline-lg text-primary">Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Anda masuk sebagai <span class="font-label text-label-lg text-primary uppercase">{{ auth()->user()->role }}</span>.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">article</span>
                <h2 class="font-headline text-title-lg text-on-surface">Konten Berita &amp; Pengumuman</h2>
                <p class="font-body text-body-md text-on-surface-variant">Modul pengelolaan berita dan pengumuman akan tersedia untuk Admin dan Editor.</p>
            </div>

            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}" class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-headline-md text-primary" aria-hidden="true">group</span>
                    <h2 class="font-headline text-title-lg text-on-surface">Manajemen Pengguna</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Kelola akun Admin dan Editor portal kemahasiswaan.</p>
                </a>
            @endif
        </div>
    </div>
</x-layouts.admin>
