<form action="{{ $action }}" method="POST" class="w-full max-w-3xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
        <div class="sm:col-span-2">
            <x-admin.input label="Nama" name="name" :value="$testimonial->name" required />
        </div>
        <x-admin.input label="Inisial" name="initials" :value="$testimonial->initials" maxlength="8" placeholder="MR" />
    </div>

    <x-admin.input label="Peran / Asal" name="role" :value="$testimonial->role" placeholder="Alumni D4 Teknik Informatika 2025" />
    <x-admin.textarea label="Kutipan Testimoni" name="quote" :value="$testimonial->quote" :rows="5" required />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-start">
        <x-admin.input label="Urutan Tampil" name="sort_order" type="number" min="0" :value="old('sort_order', $testimonial->sort_order ?? 0)" />
        <div class="pt-6">
            <x-admin.checkbox label="Tampilkan di beranda" name="is_active" :checked="(bool) $testimonial->is_active" />
        </div>
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
