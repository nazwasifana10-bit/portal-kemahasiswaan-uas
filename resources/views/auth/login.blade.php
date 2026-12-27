<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Portal Admin Kemahasiswaan Politeknik Negeri Banjarmasin.">
    <title>Login Admin — Portal Kemahasiswaan Politeknik Negeri Banjarmasin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Mulish:wght@700;800&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low text-on-surface font-body min-h-screen flex flex-col justify-between">
    <header class="py-6 px-gutter-md md:px-page-margin">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-gutter-md">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Portal Publik</span>
            </a>
            <span class="hidden sm:inline font-mono text-mono-md text-on-surface-variant">Panel Pengelola Konten</span>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-gutter-md md:px-page-margin py-8">
        <div class="w-full max-w-md rounded-lg bg-surface-container-lowest border border-outline-variant shadow-md overflow-hidden">
            <div class="bg-primary-container text-on-primary px-gutter-lg sm:px-gutter-xl py-gutter-lg border-b-4 border-secondary-container flex items-center gap-4">
                <div class="w-12 h-12 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center font-headline text-title-lg shrink-0">
                    PB
                </div>
                <div class="flex flex-col">
                    <h1 class="font-headline text-headline-sm text-on-primary">Login Portal Admin</h1>
                    <p class="font-body text-body-sm text-on-primary-container">Kemahasiswaan Politeknik Negeri Banjarmasin</p>
                </div>
            </div>

            <form action="{{ route('login.store') }}" method="POST" class="p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md" x-data="{ showPassword: false }">
                @csrf

                @if (session('status'))
                    <div class="rounded border border-success-container bg-success-container text-on-success-container px-4 py-3 font-body text-body-sm" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <label for="email" class="flex flex-col gap-gutter-xs w-full">
                    <span class="font-label text-label-md text-on-surface">Email Institusi</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">mail</span>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                            autofocus
                            inputmode="email"
                            placeholder="admin@poliban.ac.id"
                            aria-describedby="email-help @error('email') email-error @enderror"
                            @error('email') aria-invalid="true" @enderror
                            class="w-full rounded border bg-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-2 focus:outline-none @error('email') border-error focus:border-error focus:ring-error/20 @else border-outline-variant focus:border-primary focus:ring-primary/20 @enderror"
                        >
                    </div>
                    <span id="email-help" class="font-body text-body-sm text-on-surface-variant">Masuk menggunakan akun Admin atau Editor resmi.</span>
                    @error('email')
                        <span id="email-error" class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>
                    @enderror
                </label>

                <div class="flex flex-col gap-gutter-xs w-full">
                    <label for="password" class="font-label text-label-md text-on-surface">Kata Sandi</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">lock</span>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            x-bind:type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            @error('password') aria-invalid="true" @enderror
                            class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-10 pr-11 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            :aria-pressed="showPassword"
                            class="absolute right-2.5 p-1 text-on-surface-variant hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
                        </button>
                    </div>
                    @error('password')
                        <span class="font-body text-body-sm text-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label for="remember" class="inline-flex items-center gap-2 cursor-pointer">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="rounded border-outline-variant text-primary focus:ring-primary">
                        <span class="font-body text-body-sm text-on-surface-variant">Ingat sesi saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center px-5 py-3 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary-container transition-colors duration-state-change"
                >
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
    </main>

    <footer class="py-6 px-gutter-md md:px-page-margin text-center font-body text-body-sm text-on-surface-variant">
        &copy; {{ date('Y') }} Bidang Kemahasiswaan Politeknik Negeri Banjarmasin &bull; Akses Terbatas
    </footer>
</body>
</html>
