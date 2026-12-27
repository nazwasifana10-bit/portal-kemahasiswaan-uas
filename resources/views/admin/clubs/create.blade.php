<x-layouts.admin title="Tambah UKM" subtitle="Tambahkan Unit Kegiatan Mahasiswa baru">
    @include('admin.clubs._form', [
        'club' => $club,
        'action' => route('admin.clubs.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan UKM',
    ])
</x-layouts.admin>
