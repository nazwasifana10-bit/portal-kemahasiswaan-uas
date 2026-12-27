@php
    $roleValue = old('role', $user->role ?? 'editor');
@endphp

<form action="{{ $action }}" method="POST" class="w-full max-w-2xl rounded-md bg-surface-container-lowest border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-admin.input label="Nama Lengkap" name="name" :value="$user->name" required autocomplete="name" />
    <x-admin.input label="Email Institusi" name="email" type="email" :value="$user->email" required autocomplete="email" />

    <label for="role" class="flex flex-col gap-gutter-xs w-full">
        <span class="font-label text-label-md text-on-surface">Peran <span class="text-error" aria-hidden="true">*</span></span>
        <select id="role" name="role" required class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none">
            <option value="editor" @selected($roleValue === 'editor')>Editor — hanya berita &amp; pengumuman</option>
            <option value="admin" @selected($roleValue === 'admin')>Admin — seluruh modul</option>
        </select>
        @error('role')<span class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>@enderror
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <x-admin.input
            label="Kata Sandi"
            name="password"
            type="password"
            :required="$user->exists === false"
            autocomplete="new-password"
            :help="$user->exists ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.'"
        />
        <x-admin.input label="Konfirmasi Kata Sandi" name="password_confirmation" type="password" :required="$user->exists === false" autocomplete="new-password" />
    </div>

    <div class="flex flex-wrap justify-end gap-gutter-sm pt-2 border-t border-outline-variant">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-primary font-label text-label-lg hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change">{{ $submitLabel }}</button>
    </div>
</form>
