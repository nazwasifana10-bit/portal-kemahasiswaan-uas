<?php

namespace Tests\Feature;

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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function editor(): User
    {
        return User::factory()->editor()->create();
    }

    private function fakePng(string $name = 'gambar.png'): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $content);
    }

    public function test_editor_can_manage_berita_and_pengumuman_but_is_forbidden_from_admin_only_modules(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get(route('admin.berita.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.berita.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.create'))->assertOk();

        $adminOnlyRoutes = [
            'admin.hero-slides.index',
            'admin.hero-slides.create',
            'admin.pages.index',
            'admin.pages.create',
            'admin.study-programs.index',
            'admin.study-programs.create',
            'admin.facilities.index',
            'admin.facilities.create',
            'admin.testimonials.index',
            'admin.testimonials.create',
            'admin.site-links.index',
            'admin.site-links.create',
            'admin.clubs.index',
            'admin.clubs.create',
            'admin.club-events.index',
            'admin.club-events.create',
            'admin.users.index',
            'admin.users.create',
        ];

        foreach ($adminOnlyRoutes as $routeName) {
            $this->actingAs($editor)->get(route($routeName))->assertForbidden();
        }
    }

    public function test_admin_can_create_update_and_delete_berita_with_image_upload_and_cleanup(): void
    {
        config(['portal.media_disk' => 'uploads_test']);
        Storage::fake('uploads_test');

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSee('Kelola Berita');

        $this->actingAs($admin)
            ->get(route('admin.berita.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Prestasi Baru Mahasiswa Poliban',
                'category' => 'Prestasi',
                'excerpt' => 'Ringkasan prestasi baru.',
                'body' => "Paragraf pertama.\n\nParagraf kedua.",
                'status' => 'published',
                'image' => $this->fakePng('awal.png'),
            ])
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('status');

        $post = Post::query()->where('slug', 'prestasi-baru-mahasiswa-poliban')->firstOrFail();

        $this->assertSame(Post::TYPE_BERITA, $post->type);
        $this->assertSame($admin->id, $post->user_id);
        $this->assertNotNull($post->published_at);
        $this->assertTrue(Storage::disk('uploads_test')->exists($post->image));

        $oldImage = $post->image;

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $post), [
                'title' => 'Prestasi Baru Mahasiswa Poliban (Diperbarui)',
                'slug' => 'prestasi-baru-mahasiswa-poliban',
                'category' => 'Prestasi',
                'excerpt' => 'Ringkasan diperbarui.',
                'body' => 'Isi berita diperbarui.',
                'status' => 'published',
                'image' => $this->fakePng('baru.png'),
            ])
            ->assertRedirect(route('admin.berita.index'));

        $post->refresh();

        $this->assertSame('Prestasi Baru Mahasiswa Poliban (Diperbarui)', $post->title);
        $this->assertNotSame($oldImage, $post->image);
        $this->assertFalse(Storage::disk('uploads_test')->exists($oldImage));
        $this->assertTrue(Storage::disk('uploads_test')->exists($post->image));

        $newImage = $post->image;

        $this->actingAs($admin)
            ->delete(route('admin.berita.destroy', $post))
            ->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertFalse(Storage::disk('uploads_test')->exists($newImage));
    }

    public function test_pengumuman_module_stores_pengumuman_type_and_cannot_edit_berita(): void
    {
        $admin = $this->admin();
        $berita = Post::factory()->published()->for($admin)->create(['title' => 'Berita Biasa']);

        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), [
                'title' => 'Pengumuman Resmi Kampus',
                'category' => 'Pengumuman',
                'body' => 'Isi pengumuman resmi.',
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $pengumuman = Post::query()->where('slug', 'pengumuman-resmi-kampus')->firstOrFail();

        $this->assertSame(Post::TYPE_PENGUMUMAN, $pengumuman->type);
        $this->assertSame('draft', $pengumuman->status);

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.edit', $berita))
            ->assertNotFound();

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Pengumuman Resmi Kampus')
            ->assertDontSee('Berita Biasa');
    }

    public function test_admin_post_list_places_undated_drafts_after_dated_posts(): void
    {
        $admin = $this->admin();

        Post::factory()->published()->for($admin)->create([
            'title' => 'Berita Bertanggal',
            'published_at' => now()->subDay(),
        ]);
        Post::factory()->for($admin)->create([
            'title' => 'Draf Tanpa Tanggal',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSeeInOrder(['Berita Bertanggal', 'Draf Tanpa Tanggal']);
    }

    public function test_post_search_uses_where_like_and_slug_must_be_unique(): void
    {
        $admin = $this->admin();

        Post::factory()->published()->for($admin)->create(['title' => 'Berita Robotika Cerdas', 'slug' => 'berita-robotika-cerdas', 'category' => 'Prestasi']);
        Post::factory()->published()->for($admin)->create(['title' => 'Berita Akuntansi', 'slug' => 'berita-akuntansi', 'category' => 'Akademik']);

        $this->actingAs($admin)
            ->get(route('admin.berita.index', ['q' => 'Robotika']))
            ->assertOk()
            ->assertSee('Berita Robotika Cerdas')
            ->assertDontSee('Berita Akuntansi');

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'title' => 'Duplikat',
                'slug' => 'berita-robotika-cerdas',
                'body' => 'Isi.',
                'status' => 'draft',
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_admin_can_crud_hero_slides_with_image(): void
    {
        config(['portal.media_disk' => 'uploads_test']);
        Storage::fake('uploads_test');

        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.hero-slides.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.hero-slides.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.hero-slides.store'), [
                'title' => 'Slide Baru',
                'badge' => 'Info',
                'description' => 'Deskripsi slide.',
                'cta_label' => 'Lihat',
                'cta_url' => '/berita',
                'sort_order' => 2,
                'is_active' => '1',
                'image' => $this->fakePng(),
            ])
            ->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()->where('title', 'Slide Baru')->firstOrFail();
        $this->assertTrue($slide->is_active);
        $this->assertTrue(Storage::disk('uploads_test')->exists($slide->image));

        $this->actingAs($admin)
            ->get(route('admin.hero-slides.edit', $slide))
            ->assertOk()
            ->assertSee('Slide Baru');

        $oldImage = $slide->image;

        $this->actingAs($admin)
            ->put(route('admin.hero-slides.update', $slide), [
                'title' => 'Slide Diperbarui',
                'sort_order' => 3,
                'is_active' => '0',
                'remove_image' => '1',
            ])
            ->assertRedirect(route('admin.hero-slides.index'));

        $slide->refresh();
        $this->assertSame('Slide Diperbarui', $slide->title);
        $this->assertFalse($slide->is_active);
        $this->assertNull($slide->image);
        $this->assertFalse(Storage::disk('uploads_test')->exists($oldImage));

        $this->actingAs($admin)
            ->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
    }

    public function test_admin_can_crud_pages_and_public_profile_reads_updated_content(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.pages.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pages.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title' => 'Visi Misi Baru',
                'slug' => 'visi-misi',
                'content' => "Visi:\nVisi dari admin.\n\nMisi:\n1. Misi pertama admin.\n2. Misi kedua admin.",
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page = Page::query()->where('slug', 'visi-misi')->firstOrFail();
        $this->assertTrue($page->is_published);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Visi dari admin.')
            ->assertSee('Misi pertama admin.')
            ->assertSee('Misi kedua admin.');

        $this->actingAs($admin)
            ->put(route('admin.pages.update', $page), [
                'title' => 'Visi Misi Diperbarui',
                'slug' => 'visi-misi',
                'content' => "Visi:\nVisi diperbarui.\n\nMisi:\n1. Misi diperbarui.",
                'is_published' => '0',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $this->assertFalse($page->fresh()->is_published);
        $this->get('/profil')->assertOk()->assertDontSee('Visi diperbarui.');

        $this->actingAs($admin)
            ->delete(route('admin.pages.destroy', $page))
            ->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_admin_can_crud_study_programs_with_unique_slug(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.study-programs.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.study-programs.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.study-programs.store'), [
                'name' => 'Teknik Otomasi Industri',
                'degree' => 'D4',
                'accreditation' => 'Baik Sekali',
                'icon' => 'memory',
                'description' => 'Deskripsi program studi baru.',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::query()->where('slug', 'teknik-otomasi-industri')->firstOrFail();
        $this->assertTrue($program->is_active);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Teknik Otomasi Industri');

        $this->actingAs($admin)
            ->put(route('admin.study-programs.update', $program), [
                'name' => 'Teknik Otomasi Industri Diperbarui',
                'slug' => 'teknik-otomasi-industri',
                'degree' => 'D4',
                'description' => 'Deskripsi diperbarui.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertSame('Teknik Otomasi Industri Diperbarui', $program->fresh()->name);

        $this->actingAs($admin)
            ->post(route('admin.study-programs.store'), [
                'name' => 'Duplikat',
                'slug' => 'teknik-otomasi-industri',
                'degree' => 'D3',
                'description' => 'Duplikat.',
            ])
            ->assertSessionHasErrors('slug');

        $this->actingAs($admin)
            ->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_admin_can_crud_facilities_with_image(): void
    {
        config(['portal.media_disk' => 'uploads_test']);
        Storage::fake('uploads_test');

        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.facilities.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.facilities.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Ruang Kreatif Baru',
                'icon' => 'science',
                'description' => 'Fasilitas baru untuk mahasiswa.',
                'sort_order' => 2,
                'is_active' => '1',
                'image' => $this->fakePng('fasilitas.png'),
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('slug', 'ruang-kreatif-baru')->firstOrFail();
        $this->assertTrue(Storage::disk('uploads_test')->exists($facility->image));

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Ruang Kreatif Baru');

        $oldImage = $facility->image;

        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), [
                'name' => 'Ruang Kreatif Baru Diperbarui',
                'slug' => 'ruang-kreatif-baru',
                'description' => 'Deskripsi diperbarui.',
                'is_active' => '1',
                'remove_image' => '1',
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertNull($facility->image);
        $this->assertFalse(Storage::disk('uploads_test')->exists($oldImage));

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_admin_can_crud_testimonials(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.testimonials.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.testimonials.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.testimonials.store'), [
                'name' => 'Andi Mahasiswa',
                'role' => 'Alumni D3 Teknik Mesin',
                'quote' => 'Pengalaman luar biasa mengikuti UKM.',
                'initials' => 'AM',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('name', 'Andi Mahasiswa')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Pengalaman luar biasa mengikuti UKM.');

        $this->actingAs($admin)
            ->put(route('admin.testimonials.update', $testimonial), [
                'name' => 'Andi Mahasiswa Diperbarui',
                'role' => 'Alumni',
                'quote' => 'Kutipan diperbarui.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.testimonials.index'));
        $this->assertSame('Kutipan diperbarui.', $testimonial->fresh()->quote);

        $this->actingAs($admin)
            ->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
    }

    public function test_admin_can_crud_site_links_and_footer_reads_database(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.site-links.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.site-links.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.site-links.store'), [
                'label' => 'Portal Beasiswa Baru',
                'url' => 'https://beasiswa.example.test',
                'icon' => 'open_in_new',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.site-links.index'));

        $link = SiteLink::query()->where('label', 'Portal Beasiswa Baru')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Portal Beasiswa Baru');

        $this->actingAs($admin)
            ->put(route('admin.site-links.update', $link), [
                'label' => 'Portal Beasiswa Diperbarui',
                'url' => 'https://beasiswa.example.test',
                'sort_order' => 1,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.site-links.index'));

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Portal Beasiswa Diperbarui');

        $this->actingAs($admin)
            ->delete(route('admin.site-links.destroy', $link))
            ->assertRedirect(route('admin.site-links.index'));
        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);
    }

    public function test_admin_can_crud_clubs_with_image_and_search(): void
    {
        config(['portal.media_disk' => 'uploads_test']);
        Storage::fake('uploads_test');

        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.clubs.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.clubs.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.clubs.store'), [
                'name' => 'UKM Debat Poliban',
                'field' => 'Penalaran & Teknologi',
                'description' => 'Wadah debat mahasiswa.',
                'is_active' => '1',
                'image' => $this->fakePng('ukm.png'),
            ])
            ->assertRedirect(route('admin.clubs.index'));

        $club = Club::query()->where('slug', 'ukm-debat-poliban')->firstOrFail();
        $this->assertTrue(Storage::disk('uploads_test')->exists($club->image));

        $this->actingAs($admin)
            ->get(route('admin.clubs.index', ['q' => 'Debat']))
            ->assertOk()
            ->assertSee('UKM Debat Poliban');

        $this->get('/ukm')
            ->assertOk()
            ->assertSee('UKM Debat Poliban');

        $this->actingAs($admin)
            ->put(route('admin.clubs.update', $club), [
                'name' => 'UKM Debat Poliban Diperbarui',
                'slug' => 'ukm-debat-poliban',
                'field' => 'Penalaran & Teknologi',
                'description' => 'Deskripsi diperbarui.',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.clubs.index'));

        $this->get('/ukm')
            ->assertOk()
            ->assertDontSee('UKM Debat Poliban Diperbarui');

        $this->actingAs($admin)
            ->delete(route('admin.clubs.destroy', $club))
            ->assertRedirect(route('admin.clubs.index'));
        $this->assertDatabaseMissing('clubs', ['id' => $club->id]);
    }

    public function test_admin_can_crud_club_events_with_validation(): void
    {
        $admin = $this->admin();
        $club = Club::factory()->create(['name' => 'UKM Robotika Poliban']);

        $this->actingAs($admin)->get(route('admin.club-events.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.club-events.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.club-events.store'), [
                'club_id' => $club->id,
                'title' => 'Lokakarya Baru',
                'description' => 'Deskripsi lokakarya.',
                'location' => 'Aula',
                'starts_at' => '2027-03-10 09:00:00',
                'ends_at' => '2027-03-10 12:00:00',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.club-events.index'));

        $event = ClubEvent::query()->where('slug', 'lokakarya-baru')->firstOrFail();
        $this->assertTrue($event->is_published);

        $this->get('/agenda')
            ->assertOk()
            ->assertSee('Lokakarya Baru');

        $this->get('/ukm/'.$club->slug)
            ->assertOk()
            ->assertSee('Lokakarya Baru');

        $this->actingAs($admin)
            ->post(route('admin.club-events.store'), [
                'club_id' => $club->id,
                'title' => 'Kegiatan Salah Waktu',
                'description' => 'Deskripsi.',
                'starts_at' => '2027-03-10 12:00:00',
                'ends_at' => '2027-03-10 09:00:00',
            ])
            ->assertSessionHasErrors('ends_at');

        $this->actingAs($admin)
            ->put(route('admin.club-events.update', $event), [
                'club_id' => $club->id,
                'title' => 'Lokakarya Baru Diperbarui',
                'slug' => 'lokakarya-baru',
                'description' => 'Deskripsi diperbarui.',
                'location' => 'Aula',
                'starts_at' => '2027-03-10 09:00:00',
                'ends_at' => '2027-03-10 13:00:00',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.club-events.index'));
        $this->assertSame('Lokakarya Baru Diperbarui', $event->fresh()->title);

        $this->actingAs($admin)
            ->delete(route('admin.club-events.destroy', $event))
            ->assertRedirect(route('admin.club-events.index'));
        $this->assertDatabaseMissing('club_events', ['id' => $event->id]);
    }

    public function test_admin_can_crud_users_with_hashed_password_and_cannot_delete_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Baru',
                'email' => 'Editor.Baru@Example.Test',
                'role' => 'editor',
                'password' => 'rahasia-baru-123',
                'password_confirmation' => 'rahasia-baru-123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'editor.baru@example.test')->firstOrFail();
        $this->assertSame('editor', $user->role);
        $this->assertTrue(Hash::check('rahasia-baru-123', $user->password));

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Editor Diperbarui',
                'email' => 'editor.baru@example.test',
                'role' => 'admin',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Editor Diperbarui', $user->name);
        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check('rahasia-baru-123', $user->password));

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_dashboard_and_admin_forms_render(): void
    {
        $admin = $this->admin();
        User::factory()->editor()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin');

        $routes = [
            'admin.hero-slides.create',
            'admin.pages.create',
            'admin.study-programs.create',
            'admin.facilities.create',
            'admin.testimonials.create',
            'admin.site-links.create',
            'admin.clubs.create',
            'admin.club-events.create',
            'admin.users.create',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }
    }
}
