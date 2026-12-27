<x-layouts.admin :title="'Kelola '.$label" :subtitle="'Tambah, sunting, dan publikasikan '.strtolower($label).' ke portal publik'">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <form action="{{ route("admin.{$type}.index") }}" method="GET" role="search" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <label for="search" class="sr-only">Cari {{ strtolower($label) }}</label>
                <div class="relative flex items-center w-full sm:w-64">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input id="search" name="q" type="search" value="{{ $search }}" placeholder="Cari judul, kategori..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-3 py-2 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>
                <label for="status" class="sr-only">Filter status</label>
                <select id="status" name="status" class="rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    <option value="" @selected($status === '')>Semua Status</option>
                    <option value="published" @selected($status === 'published')>Terbit</option>
                    <option value="draft" @selected($status === 'draft')>Draf</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded bg-surface-container-lowest border border-outline-variant text-primary font-label text-label-lg hover:bg-surface-container-low whitespace-nowrap">Terapkan</button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route("admin.{$type}.index") }}" class="px-3 py-2 font-label text-label-lg text-primary hover:text-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route("admin.{$type}.create") }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah {{ $label }}</span>
            </a>
        </div>

        <div class="w-full rounded-md border border-outline-variant bg-surface-container-lowest overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Judul</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kategori</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Penulis</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($posts as $post)
                            <tr class="hover:bg-surface-container-low/60 transition-colors duration-state-change">
                                <td class="px-4 py-3.5">
                                    <p class="font-title text-title-sm text-on-surface">{{ $post->title }}</p>
                                    <p class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ \App\Support\DateFormat::short($post->published_at ?? $post->created_at) }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">{{ $post->category ?: '-' }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($post->status === 'published')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Terbit</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Draf</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">{{ $post->user?->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route("admin.{$type}.edit", $post) }}" aria-label="Edit {{ $label }} {{ $post->title }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-outline-variant bg-surface-container-lowest text-primary hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">edit</span>
                                        </a>
                                        <form action="{{ route("admin.{$type}.destroy", $post) }}" method="POST" onsubmit="return confirm('Hapus {{ $label }} ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $label }} {{ $post->title }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-outline-variant bg-surface-container-lowest text-error hover:bg-error-container">
                                                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center font-body text-body-sm text-on-surface-variant">Belum ada data {{ strtolower($label) }} yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $posts->links() }}
    </div>
</x-layouts.admin>
