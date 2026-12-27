<x-layouts.admin title="Sunting Pengguna" subtitle="Perbarui data akun dan peran pengguna">
    @include('admin.users._form', [
        'user' => $user,
        'action' => route('admin.users.update', $user),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
