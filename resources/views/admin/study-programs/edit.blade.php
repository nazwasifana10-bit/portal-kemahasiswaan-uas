<x-layouts.admin title="Sunting Program Studi" subtitle="Perbarui informasi program studi pada portal publik">
    @include('admin.study-programs._form', [
        'program' => $program,
        'action' => route('admin.study-programs.update', $program),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
