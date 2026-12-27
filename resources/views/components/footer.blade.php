<footer class="bg-primary text-on-primary pt-12 pb-8 px-gutter-md md:px-page-margin">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-10 border-b border-on-primary-container/20">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center font-headline text-title-md">PB</div>
                <span class="font-headline text-title-lg text-on-primary">Kemahasiswaan Poliban</span>
            </div>
            <p class="font-body text-body-md text-on-primary-container max-w-prose">
                Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin Utara, Kalimantan Selatan 70123.
            </p>
            <p class="font-mono text-mono-md text-on-primary-container">kemahasiswaan@poliban.ac.id</p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-headline text-title-sm text-secondary-container uppercase tracking-wider">Navigasi Portal</h3>
            <ul class="flex flex-col gap-2 font-body text-body-md text-on-primary-container">
                <li><a href="{{ route('home') }}" class="hover:text-on-primary transition-colors duration-state-change">Beranda</a></li>
                <li><a href="{{ route('profile') }}" class="hover:text-on-primary transition-colors duration-state-change">Profil &amp; Visi Misi</a></li>
                <li><a href="{{ route('study-programs') }}" class="hover:text-on-primary transition-colors duration-state-change">Program Studi</a></li>
                <li><a href="{{ route('facilities') }}" class="hover:text-on-primary transition-colors duration-state-change">Fasilitas</a></li>
                <li><a href="{{ route('news.index') }}" class="hover:text-on-primary transition-colors duration-state-change">Berita &amp; Pengumuman</a></li>
            </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <h3 class="font-headline text-title-sm text-secondary-container uppercase tracking-wider">Tautan Sistem Informasi</h3>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 font-body text-body-md text-on-primary-container">
                <li><a href="#" class="hover:text-on-primary inline-flex items-center gap-1 transition-colors duration-state-change">SIAKAD Poliban <span class="material-symbols-outlined text-body-sm" aria-hidden="true">open_in_new</span></a></li>
                <li><a href="#" class="hover:text-on-primary inline-flex items-center gap-1 transition-colors duration-state-change">PMB Poliban <span class="material-symbols-outlined text-body-sm" aria-hidden="true">open_in_new</span></a></li>
                <li><a href="#" class="hover:text-on-primary inline-flex items-center gap-1 transition-colors duration-state-change">E-Learning <span class="material-symbols-outlined text-body-sm" aria-hidden="true">open_in_new</span></a></li>
                <li><a href="#" class="hover:text-on-primary inline-flex items-center gap-1 transition-colors duration-state-change">Perpustakaan <span class="material-symbols-outlined text-body-sm" aria-hidden="true">open_in_new</span></a></li>
                <li><a href="#" class="hover:text-on-primary inline-flex items-center gap-1 transition-colors duration-state-change">Tracer Study <span class="material-symbols-outlined text-body-sm" aria-hidden="true">open_in_new</span></a></li>
                @if (Route::has('login'))
                    <li><a href="{{ route('login') }}" class="hover:text-secondary-container inline-flex items-center gap-1 transition-colors duration-state-change">Login Admin <span class="material-symbols-outlined text-body-sm" aria-hidden="true">lock</span></a></li>
                @endif
            </ul>
        </div>
    </div>

    <div class="max-w-7xl mx-auto pt-6 flex flex-col sm:flex-row items-center justify-between gap-gutter-sm font-body text-body-sm text-on-primary-container">
        <p>&copy; {{ date('Y') }} Bidang Kemahasiswaan Politeknik Negeri Banjarmasin. Hak cipta dilindungi.</p>
        <p>Resmi &bull; Modern &bull; Melayani</p>
    </div>
</footer>
