<x-layouts.admin title="Tambah Fasilitas" subtitle="Tambahkan fasilitas kampus baru untuk portal publik">
    @include('admin.facilities._form', [
        'facility' => $facility,
        'action' => route('admin.facilities.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Fasilitas',
    ])
</x-layouts.admin>
