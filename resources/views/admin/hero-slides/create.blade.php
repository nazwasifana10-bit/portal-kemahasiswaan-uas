<x-layouts.admin title="Tambah Hero Slide" subtitle="Tambahkan slide baru untuk beranda portal publik">
    @include('admin.hero-slides._form', [
        'slide' => $slide,
        'action' => route('admin.hero-slides.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Slide',
    ])
</x-layouts.admin>
