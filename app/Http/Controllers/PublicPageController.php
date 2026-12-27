<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    public function home()
    {
        $news = $this->news();

        return view('public.home', [
            'heroSlides' => $this->heroSlides(),
            'leadership' => $this->leadership(),
            'latestNews' => array_slice($news, 0, 2),
            'announcements' => $this->announcements($news),
            'studyProgramGroups' => $this->studyProgramGroups(),
            'facilities' => array_slice($this->facilitiesList(), 0, 4),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profile()
    {
        return view('public.profile', [
            'leadership' => $this->leadership(),
            'vision' => 'Menjadi pusat layanan dan pembinaan kemahasiswaan yang unggul, inklusif, dan berdaya saing global untuk mendukung lahirnya talenta vokasi berkarakter.',
            'missions' => [
                'Menyelenggarakan pembinaan organisasi kemahasiswaan yang tertib, transparan, dan akuntabel.',
                'Memfasilitasi pengembangan minat, bakat, penalaran, serta prestasi mahasiswa di tingkat nasional dan internasional.',
                'Memperluas akses beasiswa, kesejahteraan, dan layanan konseling bagi seluruh mahasiswa.',
                'Membangun kemitraan strategis dengan industri, pemerintah, dan masyarakat untuk pengembangan karier mahasiswa.',
                'Mendorong budaya kewirausahaan dan kepedulian sosial di lingkungan kampus.',
            ],
        ]);
    }

    public function studyPrograms()
    {
        return view('public.study-programs', [
            'programs' => $this->studyProgramsList(),
        ]);
    }

    public function facilities()
    {
        return view('public.facilities', [
            'facilities' => $this->facilitiesList(),
        ]);
    }

    public function newsIndex(Request $request)
    {
        $news = $this->news();
        $categories = array_values(array_unique(array_column($news, 'category')));
        sort($categories);

        $query = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');

        $filtered = array_values(array_filter($news, function (array $item) use ($query, $category) {
            $matchesCategory = $category === '' || $category === 'Semua' || $item['category'] === $category;
            $needle = mb_strtolower($query);
            $matchesQuery = $needle === ''
                || str_contains(mb_strtolower($item['title']), $needle)
                || str_contains(mb_strtolower($item['excerpt']), $needle)
                || str_contains(mb_strtolower($item['category']), $needle);

            return $matchesCategory && $matchesQuery;
        }));

        return view('public.news.index', [
            'news' => $filtered,
            'categories' => $categories,
            'query' => $query,
            'activeCategory' => $category,
            'totalNews' => count($news),
        ]);
    }

    public function newsShow(string $slug)
    {
        $news = collect($this->news());
        $article = $news->firstWhere('slug', $slug);

        abort_if($article === null, 404);

        $related = $news
            ->reject(fn (array $item) => $item['slug'] === $slug)
            ->sortByDesc(fn (array $item) => $item['category'] === $article['category'])
            ->take(3)
            ->values()
            ->all();

        return view('public.news.show', [
            'article' => $article,
            'related' => $related,
        ]);
    }

    private function heroSlides(): array
    {
        return [
            [
                'badge' => 'Prestasi Mahasiswa 2026',
                'title' => 'Membangun Talenta Vokasi Unggul, Berkarakter, dan Berdaya Saing Global',
                'description' => 'Pusat informasi resmi kegiatan kemahasiswaan, beasiswa, unit kegiatan mahasiswa (UKM), serta layanan pengembangan karier Politeknik Negeri Banjarmasin.',
                'image' => 'images/hero_poliban_kampus.jpg',
                'image_url' => asset('images/hero_poliban_kampus.jpg'),
                'image_alt' => 'Mahasiswa Politeknik Negeri Banjarmasin di lingkungan kampus',
            ],
            [
                'badge' => 'Kompetisi Nasional',
                'title' => 'Tim Robotika Poliban Siap Berlaga di Kontes Robot Indonesia',
                'description' => 'Dukungan penuh laboratorium riset dan pembinaan dosen pendamping untuk menghasilkan inovasi otomasi mahasiswa Kalimantan Selatan.',
                'image' => 'images/berita_robotika.jpg',
                'image_url' => asset('images/berita_robotika.jpg'),
                'image_alt' => 'Tim Robotika Poliban merakit prototipe robot',
            ],
            [
                'badge' => 'Organisasi & Bakat',
                'title' => '18 Unit Kegiatan Mahasiswa Aktif di Student Center Poliban',
                'description' => 'Temukan minat dan bakatmu di bidang penalaran, seni, olahraga, kewirausahaan, serta kepedulian sosial.',
                'image' => 'images/ukm_kegiatan.jpg',
                'image_url' => asset('images/ukm_kegiatan.jpg'),
                'image_alt' => 'Kegiatan mahasiswa bersama Unit Kegiatan Mahasiswa Poliban',
            ],
        ];
    }

    private function leadership(): array
    {
        return [
            'eyebrow' => 'Sambutan Pimpinan',
            'headline' => 'Bersama Mendorong Prestasi dan Kemandirian Mahasiswa Vokasi',
            'quote' => 'Bidang Kemahasiswaan Politeknik Negeri Banjarmasin berkomitmen memfasilitasi pengembangan potensi akademik maupun nonakademik mahasiswa melalui pembinaan organisasi kemahasiswaan, penyaluran beasiswa, serta kompetisi nasional dan internasional.',
            'body' => 'Melalui portal terpadu ini, seluruh mahasiswa, orang tua, dan mitra industri dapat mengakses informasi pengumuman resmi, direktori Unit Kegiatan Mahasiswa (UKM), serta agenda kegiatan kampus secara transparan dan terkini.',
            'name' => 'Dr. H. Ahmad Fauzi, M.T.',
            'role' => 'Wakil Direktur III Bidang Kemahasiswaan dan Kerja Sama',
            'image_url' => asset('images/sambutan_pimpinan.jpg'),
        ];
    }

    private function announcements(array $news): array
    {
        $slugs = [
            'pendaftaran-beasiswa-kip-kuliah-ppa-2026',
            'pengajuan-proposal-hibah-pkm-2027',
            'jadwal-latihan-dasar-kepemimpinan-mahasiswa',
        ];

        $items = [];

        foreach ($slugs as $slug) {
            $article = collect($news)->firstWhere('slug', $slug);

            if ($article === null) {
                continue;
            }

            $items[] = [
                'slug' => $article['slug'],
                'category' => $article['category'],
                'date_short' => $article['date_short'],
                'title' => $article['title'],
                'excerpt' => $article['excerpt'],
                'highlight' => $article['category'] === 'Beasiswa',
            ];
        }

        return $items;
    }

    private function news(): array
    {
        $items = [
            [
                'slug' => 'tim-robotika-poliban-raih-emas',
                'category' => 'Prestasi',
                'date' => '2026-12-24',
                'title' => 'Tim Robotika Poliban Raih Medali Emas KMIPN VII',
                'excerpt' => 'Inovasi robot otonom pemilah sampah karya mahasiswa Teknik Elektro unggul di tingkat politeknik se-Indonesia.',
                'image' => 'images/berita_robotika.jpg',
                'image_alt' => 'Tim Robotika Poliban merakit prototipe robot',
                'author' => 'Humas Kemahasiswaan Poliban',
                'body' => [
                    'Tim inovasi mahasiswa Politeknik Negeri Banjarmasin (Poliban) kembali menorehkan prestasi membanggakan pada ajang Kompetisi Mahasiswa Informatika Politeknik Nasional (KMIPN) VII tahun 2026. Dalam kategori Internet of Things dan Otomasi Cerdas, prototipe robot pemilah sampah organik dan anorganik berhasil meraih medali emas.',
                    'Ketua tim, Ahmad Rizaldi (D4 Teknik Elektronika), menyampaikan bahwa pengembangan prototipe dilakukan selama empat bulan di Laboratorium Robotika Student Center dengan bimbingan dosen Jurusan Teknik Elektro. Sistem memanfaatkan kamera visi komputer untuk mendeteksi material plastik, logam, dan kertas secara waktu nyata.',
                    'Wakil Direktur III Bidang Kemahasiswaan mengapresiasi capaian tersebut dan memastikan dukungan pendanaan riset mahasiswa akan terus ditingkatkan agar semakin banyak karya terapan Poliban yang siap dihilirisasi ke industri daerah.',
                ],
            ],
            [
                'slug' => 'sosialisasi-program-magang-berdampak',
                'category' => 'Akademik',
                'date' => '2026-12-21',
                'title' => 'Sosialisasi Program Magang Berdampak Semester Genap',
                'excerpt' => 'Lebih dari 35 mitra industri Kalimantan Selatan membuka kuota magang terstruktur bagi mahasiswa semester akhir.',
                'image' => 'images/berita_beasiswa.jpg',
                'image_alt' => 'Mahasiswa berdiskusi di perpustakaan Poliban',
                'author' => 'Humas Kemahasiswaan Poliban',
                'body' => [
                    'Bagian Kemahasiswaan bersama Unit Kerja Sama Industri Poliban menyelenggarakan sosialisasi Program Magang Berdampak bagi mahasiswa semester akhir dari enam jurusan.',
                    'Sebanyak 35 mitra perusahaan pertambangan, perbankan syariah, dan teknologi informasi di Kalimantan Selatan telah menandatangani komitmen penerimaan mahasiswa magang selama satu semester penuh dengan konversi SKS.',
                    'Mahasiswa yang berminat dapat mendaftar melalui masing-masing jurusan dengan melampirkan transkrip nilai dan surat rekomendasi pembimbing akademik.',
                ],
            ],
            [
                'slug' => 'pendaftaran-beasiswa-kip-kuliah-ppa-2026',
                'category' => 'Beasiswa',
                'date' => '2026-12-20',
                'title' => 'Pendaftaran Beasiswa KIP-Kuliah & PPA Tahun 2026/2027',
                'excerpt' => 'Batas unggah berkas verifikasi hingga 10 Januari 2027 melalui Bagian Kemahasiswaan.',
                'image' => 'images/hero_poliban_kampus.jpg',
                'image_alt' => 'Lingkungan kampus Politeknik Negeri Banjarmasin',
                'author' => 'Humas Kemahasiswaan Poliban',
                'body' => [
                    'Diberitahukan kepada seluruh mahasiswa aktif Politeknik Negeri Banjarmasin bahwa pendaftaran dan verifikasi berkas Beasiswa Peningkatan Prestasi Akademik (PPA) serta KIP-Kuliah jalur lanjutan dibuka mulai 20 Desember 2026 hingga 10 Januari 2027.',
                    'Mahasiswa diwajibkan melampirkan transkrip nilai terakhir dengan IPK minimal 3,25 dan surat keterangan aktif dari jurusan masing-masing.',
                    'Berkas verifikasi diunggah melalui Bagian Kemahasiswaan Gedung Student Center pada jam kerja. Pengumuman penerima akan disampaikan melalui portal resmi ini.',
                ],
            ],
            [
                'slug' => 'pengajuan-proposal-hibah-pkm-2027',
                'category' => 'Pengumuman',
                'date' => '2026-12-18',
                'title' => 'Pengajuan Proposal Hibah Program Kreativitas Mahasiswa',
                'excerpt' => 'Klinik penulisan proposal PKM dibuka setiap Selasa dan Kamis di Gedung Student Center.',
                'image' => 'images/ukm_kegiatan.jpg',
                'image_alt' => 'Kegiatan mahasiswa di Gedung Student Center',
                'author' => 'Humas Kemahasiswaan Poliban',
                'body' => [
                    'Program Kreativitas Mahasiswa (PKM) tahun 2027 kembali dibuka bagi seluruh mahasiswa aktif Politeknik Negeri Banjarmasin. Tim dapat terdiri atas tiga hingga lima mahasiswa dari jurusan yang sama atau lintas jurusan.',
                    'Klinik penulisan proposal dilaksanakan setiap Selasa dan Kamis pukul 14.00 WITA di Gedung Student Center. Peserta akan mendapatkan pendampingan dari dosen pembina dan reviewer internal.',
                    'Batas akhir pengumpulan proposal adalah 15 Februari 2027 melalui portal SIMPKB.',
                ],
            ],
            [
                'slug' => 'jadwal-latihan-dasar-kepemimpinan-mahasiswa',
                'category' => 'Agenda',
                'date' => '2026-12-15',
                'title' => 'Jadwal Latihan Dasar Kepemimpinan Mahasiswa',
                'excerpt' => 'Wajib diikuti oleh seluruh calon pengurus inti UKM dan Himpunan Mahasiswa Jurusan.',
                'image' => 'images/fasilitas_auditorium.jpg',
                'image_alt' => 'Auditorium Politeknik Negeri Banjarmasin',
                'author' => 'Humas Kemahasiswaan Poliban',
                'body' => [
                    'Latihan Dasar Kepemimpinan Mahasiswa (LDKM) semester genap akan dilaksanakan pada 8 hingga 10 Januari 2027 bertempat di Auditorium Gedung Utama Poliban.',
                    'Kegiatan ini wajib diikuti oleh seluruh calon pengurus inti Unit Kegiatan Mahasiswa (UKM) dan Himpunan Mahasiswa Jurusan yang telah terdaftar.',
                    'Peserta diharapkan membawa perlengkapan pribadi dan hadir tepat waktu. Susunan acara lengkap dapat diunduh melalui sekretariat Bagian Kemahasiswaan.',
                ],
            ],
            [
                'slug' => 'mahasiswa-poliban-juara-1-kompetisi-akuntansi',
                'category' => 'Prestasi',
                'date' => '2026-12-14',
                'title' => 'Mahasiswa Poliban Juara 1 Kompetisi Akuntansi Vokasi Nasional',
                'excerpt' => 'Delegasi Jurusan Akuntansi berhasil menyisihkan 42 tim dari politeknik negeri seluruh Indonesia.',
                'image' => 'images/fasilitas_auditorium.jpg',
                'image_alt' => 'Auditorium Politeknik Negeri Banjarmasin',
                'author' => 'Humas Kemahasiswaan Poliban',
                'body' => [
                    'Delegasi Jurusan Akuntansi Poliban berhasil meraih peringkat pertama dalam Olimpiade Akuntansi Vokasi Nasional yang diikuti oleh 42 politeknik negeri di seluruh Indonesia.',
                    'Keberhasilan ini merupakan hasil pembinaan intensif kelompok studi pasar modal dan audit syariah di bawah koordinasi Kemahasiswaan.',
                ],
            ],
        ];

        return array_map(function (array $item) {
            $item['date_short'] = $this->formatDate($item['date'], true);
            $item['date_long'] = $this->formatDate($item['date'], false);
            $item['image_url'] = asset($item['image']);
            $item['url'] = route('news.show', $item['slug']);

            return $item;
        }, $items);
    }

    private function studyProgramGroups(): array
    {
        return [
            [
                'icon' => 'memory',
                'degree' => 'D3 / D4',
                'name' => 'Teknik Elektro & Informatika',
                'description' => 'Teknik Listrik, Teknik Elektronika, Teknik Informatika, dan Sistem Informasi Kota Cerdas.',
            ],
            [
                'icon' => 'precision_manufacturing',
                'degree' => 'D3 / D4',
                'name' => 'Teknik Mesin & Alat Berat',
                'description' => 'Teknik Mesin, Teknologi Rekayasa Otomotif, dan Teknik Alat Berat terakreditasi industri.',
            ],
            [
                'icon' => 'account_balance',
                'degree' => 'D3 / D4',
                'name' => 'Akuntansi & Administrasi Bisnis',
                'description' => 'Akuntansi Lembaga Keuangan Syariah, Komputerisasi Akuntansi, dan Administrasi Bisnis.',
            ],
        ];
    }

    private function studyProgramsList(): array
    {
        return [
            [
                'name' => 'Teknik Listrik',
                'degree' => 'D3',
                'icon' => 'bolt',
                'accreditation' => 'Baik Sekali',
                'description' => 'Program studi yang mempersiapkan tenaga ahli madya di bidang instalasi, pemeliharaan, dan pengoperasian sistem kelistrikan industri.',
            ],
            [
                'name' => 'Teknik Elektronika',
                'degree' => 'D4',
                'icon' => 'memory',
                'accreditation' => 'Baik Sekali',
                'description' => 'Sarjana terapan yang menguasai sistem kendali, otomasi industri, dan pemrograman perangkat keras elektronika.',
            ],
            [
                'name' => 'Teknik Informatika',
                'degree' => 'D4',
                'icon' => 'computer',
                'accreditation' => 'Baik Sekali',
                'description' => 'Sarjana terapan bidang rekayasa perangkat lunak, jaringan, keamanan siber, dan kecerdasan artifisial.',
            ],
            [
                'name' => 'Teknik Mesin',
                'degree' => 'D3',
                'icon' => 'precision_manufacturing',
                'accreditation' => 'Baik Sekali',
                'description' => 'Program studi yang menekankan keterampilan manufaktur, perancangan mesin, dan pemeliharaan peralatan industri.',
            ],
            [
                'name' => 'Teknik Alat Berat',
                'degree' => 'D3',
                'icon' => 'agriculture',
                'accreditation' => 'Baik Sekali',
                'description' => 'Spesialisasi pemeliharaan dan perbaikan alat berat untuk mendukung sektor pertambangan, konstruksi, dan perkebunan.',
            ],
            [
                'name' => 'Akuntansi Lembaga Keuangan Syariah',
                'degree' => 'D4',
                'icon' => 'account_balance',
                'accreditation' => 'Baik Sekali',
                'description' => 'Sarjana terapan yang menguasai akuntansi dan audit keuangan syariah untuk perbankan dan lembaga keuangan.',
            ],
            [
                'name' => 'Administrasi Bisnis',
                'degree' => 'D3',
                'icon' => 'business_center',
                'accreditation' => 'Baik Sekali',
                'description' => 'Program studi yang membekali mahasiswa kemampuan manajemen perkantoran, pemasaran, dan kewirausahaan.',
            ],
            [
                'name' => 'Sistem Informasi Kota Cerdas',
                'degree' => 'D4',
                'icon' => 'location_city',
                'accreditation' => 'Baik Sekali',
                'description' => 'Sarjana terapan yang mengembangkan solusi teknologi informasi untuk tata kelola kota dan layanan publik.',
            ],
            [
                'name' => 'Komputerisasi Akuntansi',
                'degree' => 'D3',
                'icon' => 'calculate',
                'accreditation' => 'Baik Sekali',
                'description' => 'Program studi yang memadukan akuntansi dengan pemanfaatan perangkat lunak akuntansi dan analisis data keuangan.',
            ],
        ];
    }

    private function facilitiesList(): array
    {
        $items = [
            [
                'name' => 'Gedung Student Center',
                'icon' => 'apartment',
                'description' => 'Sekretariat bersama BEM, MPM, dan 18 UKM aktif dengan ruang rapat serta ruang kreatif mahasiswa.',
            ],
            [
                'name' => 'Perpustakaan Terpadu',
                'icon' => 'local_library',
                'description' => 'Ruang baca kolaboratif dan akses jurnal digital untuk mendukung pembelajaran dan riset mahasiswa.',
            ],
            [
                'name' => 'Gelanggang Olahraga',
                'icon' => 'sports_basketball',
                'description' => 'Lapangan futsal, basket, dan panjat dinding yang dapat digunakan oleh seluruh UKM olahraga.',
            ],
            [
                'name' => 'Klinik Kesehatan Poliban',
                'icon' => 'medical_services',
                'description' => 'Layanan konsultasi kesehatan dan konseling gratis bagi mahasiswa setiap hari kerja.',
            ],
            [
                'name' => 'Auditorium Gedung Utama',
                'icon' => 'campaign',
                'description' => 'Ruang serbaguna berkapasitas besar untuk seminar, wisuda, dan kegiatan kemahasiswaan tingkat nasional.',
            ],
            [
                'name' => 'Laboratorium Terapan',
                'icon' => 'science',
                'description' => 'Laboratorium robotika, otomasi, dan komputer yang terbuka bagi kegiatan riset mahasiswa.',
            ],
        ];

        return array_map(function (array $item) {
            $item['image_url'] = asset('images/fasilitas_auditorium.jpg');

            return $item;
        }, $items);
    }

    private function testimonials(): array
    {
        return [
            [
                'quote' => 'Aktif di UKM Robotika melatih saya bekerja dalam tim lintas jurusan dan membawa pulang medali nasional sebelum lulus. Dukungan fasilitas dari Kemahasiswaan sangat terasa.',
                'name' => 'Muhammad Rizky Pratama',
                'role' => 'Alumni D4 Teknik Informatika 2025',
                'initials' => 'MR',
            ],
            [
                'quote' => 'Informasi beasiswa dan agenda pelatihan kepemimpinan di portal ini sangat membantu saya mengatur jadwal kuliah dan kegiatan organisasi secara seimbang.',
                'name' => 'Siti Nurhaliza',
                'role' => 'Mahasiswi D3 Akuntansi & Ketua UKM Koperasi',
                'initials' => 'SN',
            ],
        ];
    }

    private function formatDate(string $date, bool $short = false): string
    {
        [$year, $month, $day] = array_map('intval', explode('-', $date));

        $monthsLong = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $monthsShort = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $monthName = $short ? $monthsShort[$month] : $monthsLong[$month];

        return $day.' '.$monthName.' '.$year;
    }
}
