<?php

namespace Tests\Feature;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'portal.admin.email' => 'admin@example.test',
            'portal.admin.password' => 'rahasia-uji-123',
        ]);

        $this->seed();
    }

    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Kemahasiswaan Poliban');
        $response->assertSee('Berita Kemahasiswaan');
        $response->assertSee('Program Studi Politeknik Negeri Banjarmasin');
        $response->assertSee('Membangun Talenta Vokasi Unggul');
    }

    public function test_profile_page_renders_visi_dan_misi(): void
    {
        $response = $this->get('/profil');

        $response->assertOk();
        $response->assertSee('Visi');
        $response->assertSee('Misi');
        $response->assertSee('Menjadi pusat layanan dan pembinaan kemahasiswaan');
        $response->assertSee('Menyelenggarakan pembinaan organisasi kemahasiswaan');
    }

    public function test_study_programs_page_renders_programs(): void
    {
        $response = $this->get('/program-studi');

        $response->assertOk();
        $response->assertSee('Teknik Informatika');
        $response->assertSee('Akuntansi Lembaga Keuangan Syariah');
    }

    public function test_facilities_page_renders_facilities(): void
    {
        $response = $this->get('/fasilitas');

        $response->assertOk();
        $response->assertSee('Gedung Student Center');
        $response->assertSee('Laboratorium Terapan');
    }

    public function test_public_pages_follow_database_changes(): void
    {
        Post::query()->where('slug', 'tim-robotika-poliban-raih-emas')->update([
            'title' => 'Judul Baru Dari Database',
        ]);

        $this->get('/berita')->assertSee('Judul Baru Dari Database');

        Post::query()->where('slug', 'tim-robotika-poliban-raih-emas')->update(['status' => 'draft']);

        $this->get('/berita')->assertDontSee('Judul Baru Dari Database');
        $this->get('/berita/tim-robotika-poliban-raih-emas')->assertNotFound();
    }

    public function test_news_index_lists_and_searches_articles(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Tim Robotika Poliban Raih Medali Emas KMIPN VII')
            ->assertSee('Sosialisasi Program Magang Berdampak Semester Genap');

        $this->get('/berita?q=robotika')
            ->assertOk()
            ->assertSee('Tim Robotika Poliban Raih Medali Emas KMIPN VII')
            ->assertDontSee('Sosialisasi Program Magang Berdampak Semester Genap');

        $this->get('/berita?kategori=Beasiswa')
            ->assertOk()
            ->assertSee('Pendaftaran Beasiswa KIP-Kuliah &amp; PPA Tahun 2026/2027', false)
            ->assertDontSee('Tim Robotika Poliban Raih Medali Emas KMIPN VII');
    }

    public function test_news_detail_renders_and_unknown_slug_returns_404(): void
    {
        $this->get('/berita/tim-robotika-poliban-raih-emas')
            ->assertOk()
            ->assertSee('Tim Robotika Poliban Raih Medali Emas KMIPN VII')
            ->assertSee('24 Desember 2026');

        $this->get('/berita/tidak-ada')->assertNotFound();
    }

    public function test_ukm_directory_lists_and_searches_clubs(): void
    {
        $this->get('/ukm')
            ->assertOk()
            ->assertSee('Direktori Unit Kegiatan Mahasiswa (UKM)')
            ->assertSee('UKM Robotika Poliban')
            ->assertSee('UKM Sanggar Seni Banua');

        $this->get('/ukm?q=robotika')
            ->assertOk()
            ->assertSee('UKM Robotika Poliban')
            ->assertDontSee('UKM Sanggar Seni Banua');

        $this->get('/ukm?bidang=Olahraga')
            ->assertOk()
            ->assertSee('UKM Basket Poliban')
            ->assertDontSee('UKM Robotika Poliban');
    }

    public function test_ukm_detail_shows_club_and_its_events(): void
    {
        $this->get('/ukm/ukm-robotika-poliban')
            ->assertOk()
            ->assertSee('UKM Robotika Poliban')
            ->assertSee('Lokakarya Robotika Otonom')
            ->assertSee('Kompetisi Internal Line Follower');

        $this->get('/ukm/tidak-ada')->assertNotFound();
    }

    public function test_agenda_lists_and_filters_events_and_shows_detail(): void
    {
        $this->get('/agenda')
            ->assertOk()
            ->assertSee('Agenda Kegiatan UKM')
            ->assertSee('Lokakarya Robotika Otonom')
            ->assertSee('Pementasan Teater Banua');

        $this->get('/agenda?ukm=ukm-sanggar-seni-banua')
            ->assertOk()
            ->assertSee('Pementasan Teater Banua')
            ->assertDontSee('Lokakarya Robotika Otonom');

        $this->get('/agenda/lokakarya-robotika-otonom')
            ->assertOk()
            ->assertSee('Lokakarya Robotika Otonom')
            ->assertSee('Laboratorium Robotika Student Center')
            ->assertSee('15 Januari 2027');

        $this->get('/agenda/tidak-ada')->assertNotFound();
    }

    public function test_deleted_club_and_its_events_are_not_shown_publicly(): void
    {
        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();
        $club = Club::query()->where('slug', 'ukm-robotika-poliban')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.clubs.destroy', $club))
            ->assertRedirect(route('admin.clubs.index'));

        $this->get('/ukm')
            ->assertOk()
            ->assertDontSee('UKM Robotika Poliban');

        $this->get('/ukm/ukm-robotika-poliban')->assertNotFound();

        $this->get('/agenda')
            ->assertOk()
            ->assertDontSee('Lokakarya Robotika Otonom');

        $this->get('/agenda/lokakarya-robotika-otonom')->assertNotFound();
    }

    public function test_footer_shows_active_site_links_from_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('SIAKAD Poliban')
            ->assertSee('Tracer Study');
    }
}
