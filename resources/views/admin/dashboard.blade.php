<x-layouts.admin title="Dashboard Admin" subtitle="Ringkasan konten dan aktivitas portal Kemahasiswaan Poliban">
    <div class="flex flex-col gap-gutter-xl">
        <section aria-label="Ringkasan Statistik" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-lg">
            <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-md text-on-surface-variant">Berita Terbit</span>
                    <span class="material-symbols-outlined text-primary" aria-hidden="true">newspaper</span>
                </div>
                <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['posts_published'] }}</span>
                <span class="font-body text-body-sm text-on-surface-variant">Artikel berita berstatus terbit</span>
            </div>

            <div class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-md text-on-surface-variant">Pengumuman Aktif</span>
                    <span class="material-symbols-outlined text-primary" aria-hidden="true">campaign</span>
                </div>
                <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['announcements'] }}</span>
                <span class="font-body text-body-sm text-on-surface-variant">Pengumuman resmi terbit</span>
            </div>

            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.clubs.index') }}" class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-xs hover:border-primary transition-colors duration-state-change">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">Jumlah UKM</span>
                        <span class="material-symbols-outlined text-primary" aria-hidden="true">groups</span>
                    </div>
                    <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['clubs'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Unit Kegiatan Mahasiswa terdaftar</span>
                </a>

                <a href="{{ route('admin.club-events.index') }}" class="rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-xs hover:border-primary transition-colors duration-state-change">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-on-surface-variant">Jumlah Kegiatan UKM</span>
                        <span class="material-symbols-outlined text-secondary" aria-hidden="true">event</span>
                    </div>
                    <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['events'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Agenda kegiatan terjadwal</span>
                </a>
            @endif
        </section>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-xl items-start">
            <section class="xl:col-span-8 flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h2 class="font-headline text-title-lg text-primary">Pembaruan Konten Terbaru</h2>
                    <a href="{{ route('admin.berita.index') }}" class="font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change">Kelola Semua Berita</a>
                </div>

                <div class="w-full rounded-md border border-outline-variant bg-surface-container-lowest overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface-container-low border-b border-outline-variant">
                                <tr>
                                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Konten</th>
                                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Modul</th>
                                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                @forelse ($recentPosts as $post)
                                    <tr class="hover:bg-surface-container-low/60 transition-colors duration-state-change">
                                        <td class="px-4 py-3.5 font-body text-body-md text-on-surface">
                                            @if (auth()->user()->isAdmin())
                                                <a href="{{ route('admin.'.($post->type === 'pengumuman' ? 'pengumuman' : 'berita').'.edit', $post) }}" class="hover:text-primary hover:underline">{{ $post->title }}</a>
                                            @else
                                                {{ $post->title }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">{{ ucfirst($post->type) }}</td>
                                        <td class="px-4 py-3.5">
                                            @if ($post->status === 'published')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terbit</span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Draf</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">
                                            {{ \App\Support\DateFormat::short($post->published_at ?? $post->created_at) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center font-body text-body-sm text-on-surface-variant">Belum ada konten berita atau pengumuman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <aside class="xl:col-span-4 rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-title-lg text-primary">Aksi Cepat</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Pintasan langsung ke formulir pengelolaan konten utama.</p>
                <div class="flex flex-col gap-gutter-sm">
                    <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                        <span>Tambah Berita Baru</span>
                    </a>
                    <a href="{{ route('admin.pengumuman.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
                        <span>Tambah Pengumuman</span>
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
                            <span>Manajemen Pengguna</span>
                        </a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-layouts.admin>
