<x-layouts.admin title="Sunting Tautan" subtitle="Perbarui tautan sistem informasi pada footer publik">
    @include('admin.site-links._form', [
        'link' => $link,
        'action' => route('admin.site-links.update', $link),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
