@props([
    'title' => 'Dashboard Admin',
])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel admin Portal Kemahasiswaan Politeknik Negeri Banjarmasin.">
    <title>{{ $title }} — Portal Kemahasiswaan Politeknik Negeri Banjarmasin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Mulish:wght@700;800&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low text-on-surface font-body min-h-screen flex flex-col">
    <header class="bg-primary-container text-on-primary border-b-4 border-secondary-container">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center font-headline text-title-md">PB</span>
                <span class="font-headline text-title-md text-on-primary">Panel Admin Kemahasiswaan</span>
            </a>

            <div class="flex items-center gap-gutter-md">
                <a href="{{ route('home') }}" class="font-label text-label-md text-on-primary-container hover:text-on-primary transition-colors duration-state-change">
                    Lihat Portal
                </a>
                <div class="text-right">
                    <p class="font-title text-title-sm text-on-primary">{{ auth()->user()->name }}</p>
                    <p class="font-mono text-label-sm text-on-primary-container uppercase">{{ auth()->user()->role }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-secondary-container text-on-secondary-container font-label text-label-lg hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary transition-opacity duration-state-change"
                    >
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-md md:px-page-margin py-gutter-xl">
        {{ $slot }}
    </main>
</body>
</html>
