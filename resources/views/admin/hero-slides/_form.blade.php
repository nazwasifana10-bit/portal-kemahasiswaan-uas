<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="w-full max-w-3xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-admin.input label="Judul Slide" name="title" :value="$slide->title" required placeholder="Contoh: Membangun Talenta Vokasi Unggul" />
    <x-admin.input label="Label / Badge" name="badge" :value="$slide->badge" placeholder="Contoh: Prestasi Mahasiswa 2026" />
    <x-admin.textarea label="Deskripsi" name="description" :value="$slide->description" :rows="4" />

    <x-admin.image label="Gambar Slide" name="image" :current="$slide->image" help="Format JPG, PNG, atau WebP. Maksimal 2 MB." />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Label Tombol" name="cta_label" :value="$slide->cta_label" placeholder="Contoh: Baca Berita Terbaru" />
        <x-admin.input label="Tautan Tombol" name="cta_url" :value="$slide->cta_url" placeholder="Contoh: /berita" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-start">
        <x-admin.input label="Urutan Tampil" name="sort_order" type="number" min="0" :value="old('sort_order', $slide->sort_order ?? 0)" />
        <div class="pt-6">
            <x-admin.checkbox label="Tampilkan slide di beranda" name="is_active" :checked="(bool) $slide->is_active" />
        </div>
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
