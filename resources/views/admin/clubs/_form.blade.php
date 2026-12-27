@php
    $fields = ['Penalaran & Teknologi', 'Seni & Budaya', 'Olahraga', 'Sosial & Kerohanian'];
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="w-full max-w-3xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Nama UKM" name="name" :value="$club->name" required placeholder="UKM Robotika Poliban" />
        <x-admin.input label="Slug" name="slug" :value="$club->slug" help="Kosongkan untuk dibuat otomatis dari nama." />
    </div>

    <x-admin.input label="Bidang Minat" name="field" :value="$club->field" list="club-field-suggestions" required placeholder="Penalaran & Teknologi" />
    <datalist id="club-field-suggestions">
        @foreach ($fields as $field)
            <option value="{{ $field }}"></option>
        @endforeach
    </datalist>

    <x-admin.textarea label="Deskripsi" name="description" :value="$club->description" :rows="5" required />

    <x-admin.image label="Gambar UKM" name="image" :current="$club->image" help="Format JPG, PNG, atau WebP. Maksimal 2 MB." />

    <div class="pt-1">
        <x-admin.checkbox label="Tampilkan UKM di direktori publik" name="is_active" :checked="(bool) $club->is_active" />
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.clubs.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
