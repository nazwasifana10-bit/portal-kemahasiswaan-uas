<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="w-full max-w-3xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Nama Fasilitas" name="name" :value="$facility->name" required />
        <x-admin.input label="Slug" name="slug" :value="$facility->slug" help="Kosongkan untuk dibuat otomatis dari nama." />
    </div>

    <x-admin.input label="Ikon Material Symbols" name="icon" :value="$facility->icon" placeholder="apartment" help="Contoh: apartment, local_library, sports_basketball." />

    <x-admin.textarea label="Deskripsi" name="description" :value="$facility->description" :rows="4" required />

    <x-admin.image label="Gambar Fasilitas" name="image" :current="$facility->image" help="Opsional. Format JPG, PNG, atau WebP. Maksimal 2 MB." />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-start">
        <x-admin.input label="Urutan Tampil" name="sort_order" type="number" min="0" :value="old('sort_order', $facility->sort_order ?? 0)" />
        <div class="pt-6">
            <x-admin.checkbox label="Tampilkan di halaman publik" name="is_active" :checked="(bool) $facility->is_active" />
        </div>
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
