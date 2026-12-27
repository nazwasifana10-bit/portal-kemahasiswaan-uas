<x-layouts.admin title="Sunting Halaman" subtitle="Perbarui konten halaman portal publik">
    @include('admin.pages._form', [
        'page' => $page,
        'action' => route('admin.pages.update', $page),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
