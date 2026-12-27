<form action="{{ $action }}" method="POST" class="w-full max-w-3xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Label" name="label" :value="$link->label" required placeholder="SIAKAD Poliban" />
        <x-admin.input label="URL" name="url" :value="$link->url" required placeholder="https://siakad.poliban.ac.id" help="Boleh berupa URL lengkap, path relatif, atau #." />
    </div>

    <x-admin.input label="Ikon Material Symbols" name="icon" :value="$link->icon" placeholder="open_in_new" />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-start">
        <x-admin.input label="Urutan Tampil" name="sort_order" type="number" min="0" :value="old('sort_order', $link->sort_order ?? 0)" />
        <div class="pt-6">
            <x-admin.checkbox label="Tampilkan di footer publik" name="is_active" :checked="(bool) $link->is_active" />
        </div>
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
