<x-layouts.admin title="Sunting Hero Slide" subtitle="Perbarui konten dan gambar slide beranda">
    @include('admin.hero-slides._form', [
        'slide' => $slide,
        'action' => route('admin.hero-slides.update', $slide),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
