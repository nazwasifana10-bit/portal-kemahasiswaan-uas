<x-layouts.admin title="Tambah Testimoni" subtitle="Tambahkan testimoni mahasiswa atau alumni">
    @include('admin.testimonials._form', [
        'testimonial' => $testimonial,
        'action' => route('admin.testimonials.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Testimoni',
    ])
</x-layouts.admin>
