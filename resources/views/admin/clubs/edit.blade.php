<x-layouts.admin title="Sunting UKM" subtitle="Perbarui data Unit Kegiatan Mahasiswa">
    @include('admin.clubs._form', [
        'club' => $club,
        'action' => route('admin.clubs.update', $club),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
