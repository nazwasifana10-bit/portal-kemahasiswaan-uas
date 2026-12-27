<x-layouts.admin title="Sunting Testimoni" subtitle="Perbarui konten testimoni pada beranda">
    @include('admin.testimonials._form', [
        'testimonial' => $testimonial,
        'action' => route('admin.testimonials.update', $testimonial),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
