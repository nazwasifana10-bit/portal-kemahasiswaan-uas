<x-layouts.admin title="Tambah Kegiatan UKM" subtitle="Tambahkan agenda kegiatan Unit Kegiatan Mahasiswa">
    @include('admin.club-events._form', [
        'event' => $event,
        'action' => route('admin.club-events.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Kegiatan',
    ])
</x-layouts.admin>
