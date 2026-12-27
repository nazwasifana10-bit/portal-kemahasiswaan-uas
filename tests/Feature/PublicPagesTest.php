<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Kemahasiswaan Poliban');
        $response->assertSee('Berita Kemahasiswaan');
        $response->assertSee('Program Studi Politeknik Negeri Banjarmasin');
    }

    public function test_profile_page_renders_visi_dan_misi(): void
    {
        $response = $this->get('/profil');

        $response->assertOk();
        $response->assertSee('Visi');
        $response->assertSee('Misi');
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
}
