<x-layouts.admin title="Kelola UKM" subtitle="Kelola data Unit Kegiatan Mahasiswa yang tampil di direktori publik">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <form action="{{ route('admin.clubs.index') }}" method="GET" role="search" class="flex items-center gap-2 w-full sm:max-w-md">
                <label for="search" class="sr-only">Cari UKM</label>
                <div class="relative flex items-center w-full">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input id="search" name="q" type="search" value="{{ $search }}" placeholder="Cari nama, bidang, deskripsi..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-3 py-2 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>
                <button type="submit" class="px-4 py-2 rounded bg-surface-container-lowest border border-outline-variant text-primary font-label text-label-lg hover:bg-surface-container-low whitespace-nowrap">Cari</button>
            </form>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.club-events.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">event</span>
                    <span>Kegiatan UKM</span>
                </a>
                <a href="{{ route('admin.clubs.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah UKM</span>
                </a>
            </div>
        </div>

        <div class="w-full rounded-md border border-outline-variant bg-surface-container-lowest overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama UKM</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Bidang</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kegiatan</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($clubs as $club)
                            <tr class="hover:bg-surface-container-low/60 transition-colors duration-state-change">
                                <td class="px-4 py-3.5">
                                    <p class="font-title text-title-sm text-on-surface">{{ $club->name }}</p>
                                    <p class="font-mono text-mono-md text-on-surface-variant">{{ $club->slug }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">{{ $club->field }}</td>
                                <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface tabular-nums">{{ $club->events_count }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($club->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface-variant text-primary font-label text-label-sm">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.clubs.edit', $club) }}" aria-label="Edit UKM {{ $club->name }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-outline-variant bg-surface-container-lowest text-primary hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">edit</span>
                                        </a>
                                        <form action="{{ route('admin.clubs.destroy', $club) }}" method="POST" onsubmit="return confirm('Hapus UKM ini beserta seluruh kegiatannya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus UKM {{ $club->name }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-outline-variant bg-surface-container-lowest text-error hover:bg-error-container">
                                                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center font-body text-body-sm text-on-surface-variant">Tidak ada UKM yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $clubs->links() }}
    </div>
</x-layouts.admin>
