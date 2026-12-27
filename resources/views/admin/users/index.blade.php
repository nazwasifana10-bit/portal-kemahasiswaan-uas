<x-layouts.admin title="Manajemen Pengguna" subtitle="Kelola akun admin dan editor portal">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <form action="{{ route('admin.users.index') }}" method="GET" role="search" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <label for="search" class="sr-only">Cari pengguna</label>
                <div class="relative flex items-center w-full sm:w-64">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input id="search" name="q" type="search" value="{{ $search }}" placeholder="Cari nama atau email..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-3 py-2 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                </div>
                <label for="role" class="sr-only">Filter peran</label>
                <select id="role" name="role" class="rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                    <option value="" @selected($role === '')>Semua Peran</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                    <option value="editor" @selected($role === 'editor')>Editor</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded bg-surface-container-lowest border border-outline-variant text-primary font-label text-label-lg hover:bg-surface-container-low whitespace-nowrap">Terapkan</button>
                @if ($search !== '' || $role !== '')
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-2 font-label text-label-lg text-primary hover:text-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
                <span>Tambah Pengguna</span>
            </a>
        </div>

        <div class="w-full rounded-md border border-outline-variant bg-surface-container-lowest overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Peran</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($users as $user)
                            <tr class="hover:bg-surface-container-low/60 transition-colors duration-state-change">
                                <td class="px-4 py-3.5">
                                    <p class="font-title text-title-sm text-on-surface">{{ $user->name }}</p>
                                    @if (auth()->id() === $user->id)
                                        <span class="font-body text-body-sm text-on-surface-variant">Akun Anda</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-4 py-3.5">
                                    @if ($user->isAdmin())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Admin</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface-variant text-primary font-label text-label-sm">Editor</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.users.edit', $user) }}" aria-label="Edit pengguna {{ $user->name }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-outline-variant bg-surface-container-lowest text-primary hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">edit</span>
                                        </a>
                                        @if (auth()->id() !== $user->id)
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="Hapus pengguna {{ $user->name }}" class="inline-flex items-center justify-center w-8 h-8 rounded border border-outline-variant bg-surface-container-lowest text-error hover:bg-error-container">
                                                    <span class="material-symbols-outlined text-title-sm" aria-hidden="true">delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center font-body text-body-sm text-on-surface-variant">Tidak ada pengguna yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $users->links() }}
    </div>
</x-layouts.admin>
