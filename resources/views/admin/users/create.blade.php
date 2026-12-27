<x-layouts.admin title="Tambah Pengguna" subtitle="Buat akun admin atau editor baru">
    @include('admin.users._form', [
        'user' => $user,
        'action' => route('admin.users.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Pengguna',
    ])
</x-layouts.admin>
