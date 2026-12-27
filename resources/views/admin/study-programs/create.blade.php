<x-layouts.admin title="Tambah Program Studi" subtitle="Tambahkan program studi baru ke daftar portal publik">
    @include('admin.study-programs._form', [
        'program' => $program,
        'action' => route('admin.study-programs.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Program Studi',
    ])
</x-layouts.admin>
