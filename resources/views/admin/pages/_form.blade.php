<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="w-full max-w-3xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Judul Halaman" name="title" :value="$page->title" required />
        <x-admin.input label="Slug" name="slug" :value="$page->slug" required help="Gunakan sambutan-pimpinan atau visi-misi untuk halaman bawaan portal." />
    </div>

    <x-admin.textarea
        label="Konten"
        name="content"
        :value="$page->content"
        :rows="12"
        help="Pisahkan paragraf dengan baris kosong. Untuk halaman visi-misi, gunakan format 'Visi:' lalu isi visi, diikuti 'Misi:' dan daftar bernomor."
    />

    <x-admin.image label="Gambar Halaman" name="image" :current="$page->image" help="Opsional. Digunakan pada halaman sambutan pimpinan." />

    <div class="pt-1">
        <x-admin.checkbox label="Terbitkan halaman" name="is_published" :checked="(bool) $page->is_published" />
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
