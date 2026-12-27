@props([
    'title' => 'Dashboard Admin',
    'subtitle' => '',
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
<body class="bg-surface-container-low text-on-surface font-body antialiased">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: false }">
        {{-- Sidebar desktop --}}
        <aside class="hidden lg:flex lg:flex-col w-[260px] shrink-0 bg-primary-container text-on-primary sticky top-0 h-screen overflow-y-auto">
            <x-admin.nav />
        </aside>

        {{-- Sidebar mobile --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden" aria-hidden="true"></div>
        <aside
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 z-50 w-[260px] bg-primary-container text-on-primary overflow-y-auto lg:hidden"
            aria-label="Menu admin mobile"
        >
            <div class="flex items-center justify-between px-4 pt-4">
                <span class="font-headline text-title-sm text-on-primary">Menu Admin</span>
                <button type="button" @click="sidebarOpen = false" class="inline-flex items-center justify-center w-9 h-9 rounded text-on-primary hover:bg-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary-container" aria-label="Tutup menu">
                    <span class="material-symbols-outlined" aria-hidden="true">close</span>
                </button>
            </div>
            <x-admin.nav />
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="min-h-20 bg-surface-container-lowest border-b border-outline-variant px-gutter-md lg:px-gutter-xl py-gutter-md flex items-center justify-between gap-gutter-md sticky top-0 z-30">
                <div class="flex items-start gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant text-primary hover:bg-surface-container-low shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        aria-label="Buka menu navigasi admin"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                    </button>
                    <div class="min-w-0">
                        <h1 class="font-headline text-headline-sm text-primary truncate">{{ $title }}</h1>
                        @if ($subtitle !== '')
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-gutter-md shrink-0">
                    <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm" role="status">
                        Peran: {{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }}
                    </span>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-headline text-title-sm" aria-hidden="true">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="hidden md:flex flex-col">
                            <span class="font-title text-title-sm text-on-surface">{{ auth()->user()->name }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
                @if (session('status'))
                    <div class="rounded border border-success-container bg-success-container text-on-success-container px-4 py-3 font-body text-body-sm flex items-start gap-2" role="status">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <x-admin.errors />

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
