<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPages();
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedHeroSlides();
        $this->seedTestimonials();
        $this->seedSiteLinks();
        $this->seedClubsAndEvents();
        $this->seedPosts();
    }

    private function seedPages(): void
    {
        $pages = [
            [
                'slug' => 'visi-misi',
                'title' => 'Visi & Misi',
                'content' => "Visi:\nMenjadi pusat layanan dan pembinaan kemahasiswaan yang unggul, inklusif, dan berdaya saing global untuk mendukung lahirnya talenta vokasi berkarakter.\n\nMisi:\n1. Menyelenggarakan pembinaan organisasi kemahasiswaan yang tertib, transparan, dan akuntabel.\n2. Memfasilitasi pengembangan minat, bakat, penalaran, serta prestasi mahasiswa.\n3. Memperluas akses beasiswa, kesejahteraan, dan layanan konseling mahasiswa.\n4. Membangun kemitraan strategis dengan industri, pemerintah, dan masyarakat.\n5. Mendorong budaya kewirausahaan dan kepedulian sosial.",
                'image' => null,
            ],
            [
                'slug' => 'sambutan-pimpinan',
                'title' => 'Sambutan Pimpinan',
                'content' => "Bidang Kemahasiswaan Politeknik Negeri Banjarmasin berkomitmen memfasilitasi pengembangan potensi akademik maupun nonakademik mahasiswa melalui pembinaan organisasi kemahasiswaan, penyaluran beasiswa, serta kompetisi nasional dan internasional.\n\nMelalui portal terpadu ini, seluruh mahasiswa, orang tua, dan mitra industri dapat mengakses informasi pengumuman resmi, direktori Unit Kegiatan Mahasiswa (UKM), serta agenda kegiatan kampus secara transparan dan terkini.",
                'image' => 'images/sambutan_pimpinan.jpg',
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'image' => $page['image'],
                    'is_published' => true,
                ],
            );
        }
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            ['name' => 'Teknik Listrik', 'degree' => 'D3', 'icon' => 'bolt', 'description' => 'Program studi yang mempersiapkan tenaga ahli madya di bidang instalasi, pemeliharaan, dan pengoperasian sistem kelistrikan industri.'],
            ['name' => 'Teknik Elektronika', 'degree' => 'D4', 'icon' => 'memory', 'description' => 'Sarjana terapan yang menguasai sistem kendali, otomasi industri, dan pemrograman perangkat keras elektronika.'],
            ['name' => 'Teknik Informatika', 'degree' => 'D4', 'icon' => 'computer', 'description' => 'Sarjana terapan bidang rekayasa perangkat lunak, jaringan, keamanan siber, dan kecerdasan artifisial.'],
            ['name' => 'Teknik Mesin', 'degree' => 'D3', 'icon' => 'precision_manufacturing', 'description' => 'Program studi yang menekankan keterampilan manufaktur, perancangan mesin, dan pemeliharaan peralatan industri.'],
            ['name' => 'Teknik Alat Berat', 'degree' => 'D3', 'icon' => 'agriculture', 'description' => 'Spesialisasi pemeliharaan dan perbaikan alat berat untuk mendukung sektor pertambangan, konstruksi, dan perkebunan.'],
            ['name' => 'Akuntansi Lembaga Keuangan Syariah', 'degree' => 'D4', 'icon' => 'account_balance', 'description' => 'Sarjana terapan yang menguasai akuntansi dan audit keuangan syariah untuk perbankan dan lembaga keuangan.'],
            ['name' => 'Administrasi Bisnis', 'degree' => 'D3', 'icon' => 'business_center', 'description' => 'Program studi yang membekali mahasiswa kemampuan manajemen perkantoran, pemasaran, dan kewirausahaan.'],
            ['name' => 'Sistem Informasi Kota Cerdas', 'degree' => 'D4', 'icon' => 'location_city', 'description' => 'Sarjana terapan yang mengembangkan solusi teknologi informasi untuk tata kelola kota dan layanan publik.'],
            ['name' => 'Komputerisasi Akuntansi', 'degree' => 'D3', 'icon' => 'calculate', 'description' => 'Program studi yang memadukan akuntansi dengan pemanfaatan perangkat lunak akuntansi dan analisis data keuangan.'],
        ];

        foreach ($programs as $index => $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => Str::slug($program['name'])],
                [
                    'name' => $program['name'],
                    'degree' => $program['degree'],
                    'description' => $program['description'],
                    'icon' => $program['icon'],
                    'accreditation' => 'Baik Sekali',
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            ['name' => 'Gedung Student Center', 'icon' => 'apartment', 'description' => 'Sekretariat bersama BEM, MPM, dan 18 UKM aktif dengan ruang rapat serta ruang kreatif mahasiswa.'],
            ['name' => 'Perpustakaan Terpadu', 'icon' => 'local_library', 'description' => 'Ruang baca kolaboratif dan akses jurnal digital untuk mendukung pembelajaran dan riset mahasiswa.'],
            ['name' => 'Gelanggang Olahraga', 'icon' => 'sports_basketball', 'description' => 'Lapangan futsal, basket, dan panjat dinding yang dapat digunakan oleh seluruh UKM olahraga.'],
            ['name' => 'Klinik Kesehatan Poliban', 'icon' => 'medical_services', 'description' => 'Layanan konsultasi kesehatan dan konseling gratis bagi mahasiswa setiap hari kerja.'],
            ['name' => 'Auditorium Gedung Utama', 'icon' => 'campaign', 'description' => 'Ruang serbaguna berkapasitas besar untuk seminar, wisuda, dan kegiatan kemahasiswaan tingkat nasional.'],
            ['name' => 'Laboratorium Terapan', 'icon' => 'science', 'description' => 'Laboratorium robotika, otomasi, dan komputer yang terbuka bagi kegiatan riset mahasiswa.'],
        ];

        foreach ($facilities as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => Str::slug($facility['name'])],
                [
                    'name' => $facility['name'],
                    'description' => $facility['description'],
                    'icon' => $facility['icon'],
                    'image' => 'images/fasilitas_auditorium.jpg',
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            [
                'badge' => 'Prestasi Mahasiswa 2026',
                'title' => 'Membangun Talenta Vokasi Unggul, Berkarakter, dan Berdaya Saing Global',
                'description' => 'Pusat informasi resmi kegiatan kemahasiswaan, beasiswa, unit kegiatan mahasiswa (UKM), serta layanan pengembangan karier Politeknik Negeri Banjarmasin.',
                'image' => 'images/hero_poliban_kampus.jpg',
            ],
            [
                'badge' => 'Kompetisi Nasional',
                'title' => 'Tim Robotika Poliban Siap Berlaga di Kontes Robot Indonesia',
                'description' => 'Dukungan penuh laboratorium riset dan pembinaan dosen pendamping untuk menghasilkan inovasi otomasi mahasiswa Kalimantan Selatan.',
                'image' => 'images/berita_robotika.jpg',
            ],
            [
                'badge' => 'Organisasi & Bakat',
                'title' => '18 Unit Kegiatan Mahasiswa Aktif di Student Center Poliban',
                'description' => 'Temukan minat dan bakatmu di bidang penalaran, seni, olahraga, kewirausahaan, serta kepedulian sosial.',
                'image' => 'images/ukm_kegiatan.jpg',
            ],
        ];

        foreach ($slides as $index => $slide) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $slide['title']],
                [
                    'badge' => $slide['badge'],
                    'description' => $slide['description'],
                    'image' => $slide['image'],
                    'cta_label' => 'Baca Berita Terbaru',
                    'cta_url' => '/berita',
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Muhammad Rizky Pratama',
                'role' => 'Alumni D4 Teknik Informatika 2025',
                'initials' => 'MR',
                'quote' => 'Aktif di UKM Robotika melatih saya bekerja dalam tim lintas jurusan dan membawa pulang medali nasional sebelum lulus. Dukungan fasilitas dari Kemahasiswaan sangat terasa.',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'role' => 'Mahasiswi D3 Akuntansi & Ketua UKM Koperasi',
                'initials' => 'SN',
                'quote' => 'Informasi beasiswa dan agenda pelatihan kepemimpinan di portal ini sangat membantu saya mengatur jadwal kuliah dan kegiatan organisasi secara seimbang.',
            ],
        ];

        foreach ($testimonials as $index => $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['name' => $testimonial['name']],
                [
                    'role' => $testimonial['role'],
                    'quote' => $testimonial['quote'],
                    'initials' => $testimonial['initials'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    private function seedSiteLinks(): void
    {
        $links = [
            ['label' => 'SIAKAD Poliban', 'url' => '#', 'icon' => 'open_in_new'],
            ['label' => 'PMB Poliban', 'url' => '#', 'icon' => 'open_in_new'],
            ['label' => 'E-Learning', 'url' => '#', 'icon' => 'open_in_new'],
            ['label' => 'Perpustakaan', 'url' => '#', 'icon' => 'open_in_new'],
            ['label' => 'Tracer Study', 'url' => '#', 'icon' => 'open_in_new'],
        ];

        foreach ($links as $index => $link) {
            SiteLink::query()->updateOrCreate(
                ['label' => $link['label']],
                [
                    'url' => $link['url'],
                    'icon' => $link['icon'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    private function seedClubsAndEvents(): void
    {
        $clubsData = [
            [
                'slug' => 'ukm-robotika-poliban',
                'name' => 'UKM Robotika Poliban',
                'field' => 'Penalaran & Teknologi',
                'description' => 'Wadah pengembangan riset otomasi, mikrokontroler, dan kompetisi robotik mahasiswa lintas jurusan.',
            ],
            [
                'slug' => 'ukm-sanggar-seni-banua',
                'name' => 'UKM Sanggar Seni Banua',
                'field' => 'Seni & Budaya',
                'description' => 'Pelestarian seni tari daerah Kalimantan Selatan, teater, dan musik kampus.',
            ],
            [
                'slug' => 'ukm-basket-poliban',
                'name' => 'UKM Basket Poliban',
                'field' => 'Olahraga',
                'description' => 'Pembinaan atlet basket mahasiswa serta penyelenggaraan turnamen antarjurusan dan kompetisi regional.',
            ],
            [
                'slug' => 'ukm-koperasi-mahasiswa',
                'name' => 'UKM Koperasi Mahasiswa',
                'field' => 'Sosial & Kerohanian',
                'description' => 'Pengembangan jiwa kewirausahaan, literasi keuangan, dan kegiatan pengabdian sosial mahasiswa.',
            ],
        ];

        $clubs = [];

        foreach ($clubsData as $clubData) {
            $clubs[$clubData['slug']] = Club::query()->updateOrCreate(
                ['slug' => $clubData['slug']],
                [
                    'name' => $clubData['name'],
                    'field' => $clubData['field'],
                    'description' => $clubData['description'],
                    'image' => 'images/ukm_kegiatan.jpg',
                    'is_active' => true,
                ],
            );
        }

        $events = [
            [
                'club' => 'ukm-robotika-poliban',
                'slug' => 'lokakarya-robotika-otonom',
                'title' => 'Lokakarya Robotika Otonom',
                'description' => 'Pelatihan dasar perakitan robot otonom dan pemrograman sensor untuk mahasiswa lintas jurusan.',
                'location' => 'Laboratorium Robotika Student Center',
                'starts_at' => '2027-01-15 09:00:00',
                'ends_at' => '2027-01-15 15:00:00',
            ],
            [
                'club' => 'ukm-robotika-poliban',
                'slug' => 'kompetisi-internal-line-follower',
                'title' => 'Kompetisi Internal Line Follower',
                'description' => 'Ajang unjuk kemampuan robot line follower hasil karya anggota UKM Robotika Poliban.',
                'location' => 'Gelanggang Olahraga Poliban',
                'starts_at' => '2027-02-20 08:00:00',
                'ends_at' => '2027-02-20 17:00:00',
            ],
            [
                'club' => 'ukm-sanggar-seni-banua',
                'slug' => 'pementasan-teater-banua',
                'title' => 'Pementasan Teater Banua',
                'description' => 'Pementasan karya teater mahasiswa yang mengangkat cerita rakyat Kalimantan Selatan.',
                'location' => 'Auditorium Gedung Utama',
                'starts_at' => '2027-01-28 18:30:00',
                'ends_at' => '2027-01-28 21:00:00',
            ],
            [
                'club' => 'ukm-basket-poliban',
                'slug' => 'turnamen-basket-antarjurusan',
                'title' => 'Turnamen Basket Antarjurusan',
                'description' => 'Kompetisi basket persahabatan antarjurusan Politeknik Negeri Banjarmasin.',
                'location' => 'Gelanggang Olahraga Poliban',
                'starts_at' => '2027-02-05 08:00:00',
                'ends_at' => '2027-02-07 17:00:00',
            ],
            [
                'club' => 'ukm-koperasi-mahasiswa',
                'slug' => 'pelatihan-pengelolaan-koperasi-mahasiswa',
                'title' => 'Pelatihan Pengelolaan Koperasi Mahasiswa',
                'description' => 'Pelatihan pembukuan, tata kelola, dan pemasaran untuk pengurus koperasi mahasiswa.',
                'location' => 'Gedung Student Center',
                'starts_at' => '2027-01-20 09:00:00',
                'ends_at' => '2027-01-20 14:00:00',
            ],
        ];

        foreach ($events as $event) {
            ClubEvent::query()->updateOrCreate(
                ['slug' => $event['slug']],
                [
                    'club_id' => $clubs[$event['club']]->id,
                    'title' => $event['title'],
                    'description' => $event['description'],
                    'location' => $event['location'],
                    'starts_at' => Carbon::parse($event['starts_at']),
                    'ends_at' => Carbon::parse($event['ends_at']),
                    'is_published' => true,
                ],
            );
        }
    }

    private function seedPosts(): void
    {
        $author = User::query()->where('role', User::ROLE_ADMIN)->first();

        if ($author === null) {
            $this->command?->warn('Akun admin belum tersedia; data berita contoh dilewati.');

            return;
        }

        $posts = [
            [
                'slug' => 'tim-robotika-poliban-raih-emas',
                'type' => 'berita',
                'category' => 'Prestasi',
                'title' => 'Tim Robotika Poliban Raih Medali Emas KMIPN VII',
                'excerpt' => 'Inovasi robot otonom pemilah sampah karya mahasiswa Teknik Elektro unggul di tingkat politeknik se-Indonesia.',
                'image' => 'images/berita_robotika.jpg',
                'published_at' => '2026-12-24',
                'body' => [
                    'Tim inovasi mahasiswa Politeknik Negeri Banjarmasin (Poliban) kembali menorehkan prestasi membanggakan pada ajang Kompetisi Mahasiswa Informatika Politeknik Nasional (KMIPN) VII tahun 2026. Dalam kategori Internet of Things dan Otomasi Cerdas, prototipe robot pemilah sampah organik dan anorganik berhasil meraih medali emas.',
                    'Ketua tim, Ahmad Rizaldi (D4 Teknik Elektronika), menyampaikan bahwa pengembangan prototipe dilakukan selama empat bulan di Laboratorium Robotika Student Center dengan bimbingan dosen Jurusan Teknik Elektro.',
                    'Wakil Direktur III Bidang Kemahasiswaan mengapresiasi capaian tersebut dan memastikan dukungan pendanaan riset mahasiswa akan terus ditingkatkan.',
                ],
            ],
            [
                'slug' => 'sosialisasi-program-magang-berdampak',
                'type' => 'berita',
                'category' => 'Akademik',
                'title' => 'Sosialisasi Program Magang Berdampak Semester Genap',
                'excerpt' => 'Lebih dari 35 mitra industri Kalimantan Selatan membuka kuota magang terstruktur bagi mahasiswa semester akhir.',
                'image' => 'images/berita_beasiswa.jpg',
                'published_at' => '2026-12-21',
                'body' => [
                    'Bagian Kemahasiswaan bersama Unit Kerja Sama Industri Poliban menyelenggarakan sosialisasi Program Magang Berdampak bagi mahasiswa semester akhir dari enam jurusan.',
                    'Sebanyak 35 mitra perusahaan pertambangan, perbankan syariah, dan teknologi informasi di Kalimantan Selatan telah menandatangani komitmen penerimaan mahasiswa magang selama satu semester penuh dengan konversi SKS.',
                ],
            ],
            [
                'slug' => 'pendaftaran-beasiswa-kip-kuliah-ppa-2026',
                'type' => 'pengumuman',
                'category' => 'Beasiswa',
                'title' => 'Pendaftaran Beasiswa KIP-Kuliah & PPA Tahun 2026/2027',
                'excerpt' => 'Batas unggah berkas verifikasi hingga 10 Januari 2027 melalui Bagian Kemahasiswaan.',
                'image' => 'images/hero_poliban_kampus.jpg',
                'published_at' => '2026-12-20',
                'body' => [
                    'Diberitahukan kepada seluruh mahasiswa aktif Politeknik Negeri Banjarmasin bahwa pendaftaran dan verifikasi berkas Beasiswa Peningkatan Prestasi Akademik (PPA) serta KIP-Kuliah jalur lanjutan dibuka mulai 20 Desember 2026 hingga 10 Januari 2027.',
                    'Mahasiswa diwajibkan melampirkan transkrip nilai terakhir dengan IPK minimal 3,25 dan surat keterangan aktif dari jurusan masing-masing.',
                ],
            ],
            [
                'slug' => 'pengajuan-proposal-hibah-pkm-2027',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'title' => 'Pengajuan Proposal Hibah Program Kreativitas Mahasiswa',
                'excerpt' => 'Klinik penulisan proposal PKM dibuka setiap Selasa dan Kamis di Gedung Student Center.',
                'image' => 'images/ukm_kegiatan.jpg',
                'published_at' => '2026-12-18',
                'body' => [
                    'Program Kreativitas Mahasiswa (PKM) tahun 2027 kembali dibuka bagi seluruh mahasiswa aktif Politeknik Negeri Banjarmasin. Tim dapat terdiri atas tiga hingga lima mahasiswa dari jurusan yang sama atau lintas jurusan.',
                    'Klinik penulisan proposal dilaksanakan setiap Selasa dan Kamis pukul 14.00 WITA di Gedung Student Center.',
                ],
            ],
            [
                'slug' => 'jadwal-latihan-dasar-kepemimpinan-mahasiswa',
                'type' => 'pengumuman',
                'category' => 'Agenda',
                'title' => 'Jadwal Latihan Dasar Kepemimpinan Mahasiswa',
                'excerpt' => 'Wajib diikuti oleh seluruh calon pengurus inti UKM dan Himpunan Mahasiswa Jurusan.',
                'image' => 'images/fasilitas_auditorium.jpg',
                'published_at' => '2026-12-15',
                'body' => [
                    'Latihan Dasar Kepemimpinan Mahasiswa (LDKM) semester genap akan dilaksanakan pada 8 hingga 10 Januari 2027 bertempat di Auditorium Gedung Utama Poliban.',
                    'Kegiatan ini wajib diikuti oleh seluruh calon pengurus inti Unit Kegiatan Mahasiswa (UKM) dan Himpunan Mahasiswa Jurusan yang telah terdaftar.',
                ],
            ],
            [
                'slug' => 'mahasiswa-poliban-juara-1-kompetisi-akuntansi',
                'type' => 'berita',
                'category' => 'Prestasi',
                'title' => 'Mahasiswa Poliban Juara 1 Kompetisi Akuntansi Vokasi Nasional',
                'excerpt' => 'Delegasi Jurusan Akuntansi berhasil menyisihkan 42 tim dari politeknik negeri seluruh Indonesia.',
                'image' => 'images/fasilitas_auditorium.jpg',
                'published_at' => '2026-12-14',
                'body' => [
                    'Delegasi Jurusan Akuntansi Poliban berhasil meraih peringkat pertama dalam Olimpiade Akuntansi Vokasi Nasional yang diikuti oleh 42 politeknik negeri di seluruh Indonesia.',
                    'Keberhasilan ini merupakan hasil pembinaan intensif kelompok studi pasar modal dan audit syariah di bawah koordinasi Kemahasiswaan.',
                ],
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'user_id' => $author->id,
                    'type' => $post['type'],
                    'title' => $post['title'],
                    'category' => $post['category'],
                    'excerpt' => $post['excerpt'],
                    'body' => implode("\n\n", $post['body']),
                    'image' => $post['image'],
                    'status' => 'published',
                    'published_at' => Carbon::parse($post['published_at']),
                ],
            );
        }
    }
}
