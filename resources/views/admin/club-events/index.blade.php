<x-layouts.admin title="Kelola Kegiatan UKM" subtitle="Kelola agenda kegiatan Unit Kegiatan Mahasiswa">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <form action="{{ route('admin.club-events.index') }}" method="GET" role="search" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <label for="search" class="sr-only">Cari kegiatan UKM</label>
                <div class="relative flex items-center w-full sm:w-64">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input id="search" name="q" type="search" value="{{ $search }}" placeholder="Cari kegiatan, lokasi, UKM..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-3 py-2 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>
                <label for="club_id" class="sr-only">Filter UKM</label>
                <select id="club_id" name="club_id" class="rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    <option value="">Semua UKM</option>
                    @foreach ($clubs as $club)
                        <option value="{{ $club->id }}" @selected((string) $clubId === (string) $club->id)>{{ $club->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded bg-surface-container-lowest border border-outline-variant text-primary font-label text-label-lg hover:bg-surface-container-low whitespace-nowrap">Terapkan</button>
                @if ($search !== '' || $clubId !== '')
                    <a href="{{ route('admin.club-events.index') }}" class="px-3 py-2 font-label text-label-lg text-primary hover:text-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.club-events.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Kegiatan</span>
            </a>
        </div>

        <div class="w-full rounded-md border border-outline-variant bg-surface-container-lowest overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kegiatan</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">UKM</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($events as $event)
                            <tr class="hover:bg-surface-container-low/60 transition-colors duration-state-change">
                                <td class="px-4 py-3.5">
                                    <p class="font-title text-title-sm text-on-surface">{{ $event->title }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">{{ $event->location ?: 'Lokasi belum diisi' }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">{{ $event->club?->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">{{ \App\Support\DateFormat::short($event->starts_at) }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($event->is_published)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terbit</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Draf</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.club-events.edit', $event) }}" aria-label="Edit kegiatan {{ $event->title }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-outline-variant bg-surface-container-lowest text-primary hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">edit</span>
                                        </a>
                                        <form action="{{ route('admin.club-events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus kegiatan {{ $event->title }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-outline-variant bg-surface-container-lowest text-error hover:bg-error-container">
                                                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center font-body text-body-sm text-on-surface-variant">Tidak ada kegiatan UKM yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $events->links() }}
    </div>
</x-layouts.admin>
