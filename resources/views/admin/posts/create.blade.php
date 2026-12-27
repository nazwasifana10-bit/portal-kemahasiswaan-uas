<x-layouts.admin :title="'Tambah '.$label" :subtitle="'Buat '.strtolower($label).' baru untuk portal publik'">
    @include('admin.posts._form', [
        'post' => $post,
        'type' => $type,
        'action' => route("admin.{$type}.store"),
        'method' => 'POST',
        'submitLabel' => 'Simpan '.$label,
    ])
</x-layouts.admin>
