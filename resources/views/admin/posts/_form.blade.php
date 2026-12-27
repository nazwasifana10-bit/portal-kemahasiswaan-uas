@php
    $suggestedCategories = ['Prestasi', 'Akademik', 'Beasiswa', 'Pengumuman', 'Agenda', 'Ormawa'];
    $statusValue = old('status', $post->status ?? 'draft');
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="w-full max-w-4xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <input type="hidden" name="type" value="{{ $type }}">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Judul {{ $label }}" name="title" :value="$post->title" required placeholder="Contoh: Pembukaan Pendaftaran Beasiswa PPA 2027" />
        <x-admin.input label="Slug" name="slug" :value="$post->slug" help="Kosongkan untuk dibuat otomatis dari judul. Slug harus unik." />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
        <div class="sm:col-span-1">
            <x-admin.input label="Kategori" name="category" :value="$post->category" list="category-suggestions" placeholder="Prestasi" />
            <datalist id="category-suggestions">
                @foreach ($suggestedCategories as $category)
                    <option value="{{ $category }}"></option>
                @endforeach
            </datalist>
        </div>
        <label for="status" class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-on-surface">Status Publikasi <span class="text-error" aria-hidden="true">*</span></span>
            <select id="status" name="status" required class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                <option value="draft" @selected($statusValue === 'draft')>Draf</option>
                <option value="published" @selected($statusValue === 'published')>Terbit</option>
            </select>
            @error('status')<span class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>@enderror
        </label>
        <x-admin.input label="Tanggal Terbit" name="published_at" type="datetime-local" :value="$post->published_at?->format('Y-m-d\TH:i')" help="Kosongkan untuk otomatis saat terbit." />
    </div>

    <x-admin.textarea label="Ringkasan" name="excerpt" :value="$post->excerpt" :rows="3" placeholder="Ringkasan singkat yang tampil pada kartu berita." />

    <x-admin.textarea label="Isi {{ $label }}" name="body" :value="$post->body" :rows="12" required help="Pisahkan antar paragraf dengan baris kosong." />

    <x-admin.image label="Gambar Utama" name="image" :current="$post->image" help="Format JPG, PNG, atau WebP. Maksimal 2 MB." />

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route("admin.{$type}.index") }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
