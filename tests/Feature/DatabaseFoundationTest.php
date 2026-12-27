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
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrations_factories_and_relations_work(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->create();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($editor->isEditor());

        $post = Post::factory()->published()->pengumuman()->for($admin)->create();

        $this->assertTrue($post->user->is($admin));
        $this->assertTrue($admin->posts->contains($post));

        $club = Club::factory()
            ->has(ClubEvent::factory()->count(2), 'events')
            ->create();

        $this->assertCount(2, $club->events);
        $this->assertTrue($club->events->first()->club->is($club));

        Page::factory()->create();
        StudyProgram::factory()->create();
        Facility::factory()->create();
        HeroSlide::factory()->create();
        Testimonial::factory()->create();
        SiteLink::factory()->create();

        $this->assertDatabaseCount('pages', 1);
        $this->assertDatabaseCount('study_programs', 1);
        $this->assertDatabaseCount('facilities', 1);
        $this->assertDatabaseCount('hero_slides', 1);
        $this->assertDatabaseCount('testimonials', 1);
        $this->assertDatabaseCount('site_links', 1);
        $this->assertDatabaseCount('clubs', 1);
        $this->assertDatabaseCount('club_events', 2);
    }

    public function test_seeder_creates_admin_from_config_and_public_content(): void
    {
        config([
            'portal.admin.email' => 'Admin@Example.Test',
            'portal.admin.password' => 'rahasia-uji-123',
        ]);

        $this->seed();

        $admin = User::query()->where('email', 'admin@example.test')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('rahasia-uji-123', $admin->password));

        $this->assertDatabaseHas('pages', ['slug' => 'visi-misi']);
        $this->assertDatabaseHas('hero_slides', ['sort_order' => 1]);
        $this->assertDatabaseCount('clubs', 4);
        $this->assertDatabaseCount('club_events', 5);
        $this->assertDatabaseCount('posts', 6);

        $club = Club::query()->where('slug', 'ukm-robotika-poliban')->firstOrFail();
        $this->assertGreaterThanOrEqual(2, $club->events()->count());

        $this->seed();

        $this->assertSame(1, User::query()->where('email', 'admin@example.test')->count());
        $this->assertDatabaseCount('clubs', 4);
        $this->assertDatabaseCount('posts', 6);
    }
}
