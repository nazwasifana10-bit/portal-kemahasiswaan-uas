<x-layouts.admin title="Tambah Tautan" subtitle="Tambahkan tautan sistem informasi pada footer publik">
    @include('admin.site-links._form', [
        'link' => $link,
        'action' => route('admin.site-links.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Tautan',
    ])
</x-layouts.admin>
