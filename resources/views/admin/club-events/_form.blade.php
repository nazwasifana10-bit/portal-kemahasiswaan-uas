@php
    $selectedClub = old('club_id', $event->club_id);
    $startsValue = old('starts_at', $event->starts_at?->format('Y-m-d\TH:i'));
    $endsValue = old('ends_at', $event->ends_at?->format('Y-m-d\TH:i'));
@endphp

<form action="{{ $action }}" method="POST" class="w-full max-w-3xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label for="club_id" class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-on-surface">UKM Penyelenggara <span class="text-error" aria-hidden="true">*</span></span>
        <select id="club_id" name="club_id" required class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
            <option value="">Pilih UKM</option>
            @foreach ($clubs as $club)
                <option value="{{ $club->id }}" @selected((string) $selectedClub === (string) $club->id)>{{ $club->name }}</option>
            @endforeach
        </select>
        @error('club_id')<span class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>@enderror
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Nama Kegiatan" name="title" :value="$event->title" required placeholder="Workshop Mikrokontroler & IoT Dasar" />
        <x-admin.input label="Slug" name="slug" :value="$event->slug" help="Kosongkan untuk dibuat otomatis dari nama kegiatan." />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input label="Waktu Mulai" name="starts_at" type="datetime-local" :value="$startsValue" required />
        <x-admin.input label="Waktu Selesai" name="ends_at" type="datetime-local" :value="$endsValue" help="Opsional, harus sama atau setelah waktu mulai." />
    </div>

    <x-admin.input label="Lokasi" name="location" :value="$event->location" placeholder="Auditorium Gedung Utama" />

    <x-admin.textarea label="Deskripsi Kegiatan" name="description" :value="$event->description" :rows="5" required />

    <div class="pt-1">
        <x-admin.checkbox label="Terbitkan kegiatan di agenda publik" name="is_published" :checked="(bool) $event->is_published" />
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.club-events.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
