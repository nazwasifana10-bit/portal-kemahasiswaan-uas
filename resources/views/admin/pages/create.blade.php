<x-layouts.admin title="Tambah Halaman" subtitle="Buat halaman konten statis baru untuk portal publik">
    @include('admin.pages._form', [
        'page' => $page,
        'action' => route('admin.pages.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Halaman',
    ])
</x-layouts.admin>
