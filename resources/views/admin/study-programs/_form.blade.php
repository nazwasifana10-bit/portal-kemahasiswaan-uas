@php
    $degreeValue = old('degree', $program->degree ?? 'D3');
@endphp

<form action="{{ $action }}" method="POST" class="w-full max-w-3xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Nama Program Studi" name="name" :value="$program->name" required />
        <x-admin.input label="Slug" name="slug" :value="$program->slug" help="Kosongkan untuk dibuat otomatis dari nama." />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
        <label for="degree" class="flex flex-col gap-gutter-xs w-full">
            <span class="font-label text-label-md text-on-surface">Jenjang <span class="text-error" aria-hidden="true">*</span></span>
            <select id="degree" name="degree" required class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
                @foreach (['D3', 'D4', 'S1', 'S2'] as $degree)
                    <option value="{{ $degree }}" @selected($degreeValue === $degree)>{{ $degree }}</option>
                @endforeach
            </select>
            @error('degree')<span class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>@enderror
        </label>
        <x-admin.input label="Akreditasi" name="accreditation" :value="$program->accreditation" placeholder="Baik Sekali" />
        <x-admin.input label="Ikon Material Symbols" name="icon" :value="$program->icon" placeholder="computer" help="Contoh: bolt, computer, account_balance." />
    </div>

    <x-admin.textarea label="Deskripsi" name="description" :value="$program->description" :rows="4" required />

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-start">
        <x-admin.input label="Urutan Tampil" name="sort_order" type="number" min="0" :value="old('sort_order', $program->sort_order ?? 0)" />
        <div class="pt-6">
            <x-admin.checkbox label="Tampilkan di halaman publik" name="is_active" :checked="(bool) $program->is_active" />
        </div>
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
