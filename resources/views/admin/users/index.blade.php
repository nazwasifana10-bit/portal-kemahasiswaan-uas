<x-layouts.admin title="Manajemen Pengguna">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Admin</span>
                <h1 class="font-headline text-headline-lg text-primary">Manajemen Pengguna</h1>
                <p class="font-body text-body-md text-on-surface-variant">Daftar akun pengguna portal beserta perannya.</p>
            </div>
            <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $users->count() }} pengguna</span>
        </div>

        <div class="w-full rounded-md border border-outline-variant bg-surface-container-lowest overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-surface-container">
                        <tr>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Peran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($users as $user)
                            <tr class="hover:bg-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-3 font-title text-title-sm text-on-surface">{{ $user->name }}</td>
                                <td class="px-gutter-md py-3 font-mono text-mono-md text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-gutter-md py-3">
                                    <x-badge :variant="$user->isAdmin() ? 'highlight' : 'status'">{{ ucfirst($user->role) }}</x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
