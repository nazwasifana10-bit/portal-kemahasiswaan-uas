<x-layouts.admin title="Sunting Fasilitas" subtitle="Perbarui data fasilitas kampus pada portal publik">
    @include('admin.facilities._form', [
        'facility' => $facility,
        'action' => route('admin.facilities.update', $facility),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
