<x-layouts.admin title="Sunting Kegiatan UKM" subtitle="Perbarui agenda kegiatan Unit Kegiatan Mahasiswa">
    @include('admin.club-events._form', [
        'event' => $event,
        'action' => route('admin.club-events.update', $event),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
