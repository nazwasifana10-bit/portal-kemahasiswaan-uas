<x-layouts.admin :title="'Sunting '.$label" :subtitle="'Perbarui konten '.strtolower($label).' pada portal publik'">
    @include('admin.posts._form', [
        'post' => $post,
        'type' => $type,
        'action' => route("admin.{$type}.update", $post),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</x-layouts.admin>
