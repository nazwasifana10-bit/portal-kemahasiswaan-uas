<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\DateFormat;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PublicPageController extends Controller
{
    public function home()
    {
        $heroSlides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'badge' => $slide->badge ?? '',
                'title' => $slide->title,
                'description' => $slide->description ?? '',
                'image' => $slide->image,
                'image_url' => $slide->image_url,
                'image_alt' => $slide->title,
            ])
            ->all();

        $latestNews = Post::query()
            ->published()
            ->where('type', Post::TYPE_BERITA)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(2)
            ->get()
            ->map(fn (Post $post) => $this->formatPost($post))
            ->all();

        $announcements = Post::query()
            ->published()
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (Post $post) => [
                'slug' => $post->slug,
                'category' => $post->category ?: 'Pengumuman',
                'date_short' => DateFormat::short($post->published_at ?? $post->created_at),
                'title' => $post->title,
                'excerpt' => $this->excerpt($post),
                'highlight' => $post->category === 'Beasiswa',
            ])
            ->all();

        return view('public.home', [
            'heroSlides' => $heroSlides,
            'leadership' => $this->leadership(),
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'studyProgramGroups' => $this->studyProgramGroups(),
            'facilities' => array_slice($this->facilitiesList(), 0, 4),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profile()
    {
        $visiMisi = Page::query()
            ->where('slug', 'visi-misi')
            ->where('is_published', true)
            ->first();

        [$vision, $missions] = $this->parseVisiMisi($visiMisi?->content ?? '');

        return view('public.profile', [
            'leadership' => $this->leadership(),
            'vision' => $vision,
            'missions' => $missions,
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
        $query = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');

        $categories = Post::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->pluck('category')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $news = Post::query()
            ->published()
            ->when($category !== '' && $category !== 'Semua', fn ($builder) => $builder->where('category', $category))
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->whereLike('title', "%{$query}%")
                        ->orWhereLike('excerpt', "%{$query}%")
                        ->orWhereLike('category', "%{$query}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString()
            ->through(fn (Post $post) => $this->formatPost($post));

        return view('public.news.index', [
            'news' => $news,
            'categories' => $categories,
            'query' => $query,
            'activeCategory' => $category,
            'totalNews' => Post::query()->published()->count(),
        ]);
    }

    public function newsShow(string $slug)
    {
        $post = Post::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $article = $this->formatPost($post);

        $related = Post::query()
            ->published()
            ->whereKeyNot($post->getKey())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get()
            ->sortByDesc(fn (Post $item) => $item->category === $post->category ? 1 : 0)
            ->take(3)
            ->map(fn (Post $item) => $this->formatPost($item))
            ->values()
            ->all();

        return view('public.news.show', [
            'article' => $article,
            'related' => $related,
        ]);
    }

    public function clubsIndex(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $field = trim((string) $request->query('bidang', ''));

        $clubs = Club::query()
            ->where('is_active', true)
            ->withCount(['events' => fn ($builder) => $builder->where('is_published', true)])
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->whereLike('name', "%{$query}%")
                        ->orWhereLike('field', "%{$query}%");
                });
            })
            ->when($field !== '' && $field !== 'Semua', fn ($builder) => $builder->where('field', $field))
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $fields = Club::query()
            ->where('is_active', true)
            ->whereNotNull('field')
            ->where('field', '!=', '')
            ->pluck('field')
            ->unique()
            ->sort()
            ->values()
            ->all();

        return view('public.clubs.index', [
            'clubs' => $clubs,
            'fields' => $fields,
            'query' => $query,
            'activeField' => $field,
            'totalClubs' => Club::query()->where('is_active', true)->count(),
        ]);
    }

    public function clubsShow(string $slug)
    {
        $club = Club::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $events = $club->events()
            ->where('is_published', true)
            ->orderBy('starts_at')
            ->get()
            ->map(fn (ClubEvent $event) => $this->formatEvent($event, $club))
            ->all();

        return view('public.clubs.show', [
            'club' => [
                'name' => $club->name,
                'slug' => $club->slug,
                'field' => $club->field,
                'description' => $club->description,
                'image_url' => $club->image_url,
            ],
            'events' => $events,
        ]);
    }

    public function agendaIndex(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $clubSlug = trim((string) $request->query('ukm', ''));

        $events = ClubEvent::query()
            ->with('club')
            ->where('is_published', true)
            ->whereHas('club', fn ($builder) => $builder->where('is_active', true))
            ->when($clubSlug !== '' && $clubSlug !== 'Semua', function ($builder) use ($clubSlug) {
                $builder->whereHas('club', fn ($club) => $club->where('slug', $clubSlug));
            })
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->whereLike('title', "%{$query}%")
                        ->orWhereLike('location', "%{$query}%")
                        ->orWhereHas('club', fn ($club) => $club->whereLike('name', "%{$query}%"));
                });
            })
            ->orderBy('starts_at')
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        $clubs = Club::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('public.agenda.index', [
            'events' => $events,
            'clubs' => $clubs,
            'query' => $query,
            'activeClub' => $clubSlug,
        ]);
    }

    public function agendaShow(string $slug)
    {
        $event = ClubEvent::query()
            ->with('club')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->whereHas('club', fn ($builder) => $builder->where('is_active', true))
            ->firstOrFail();

        $related = ClubEvent::query()
            ->with('club')
            ->where('club_id', $event->club_id)
            ->whereKeyNot($event->getKey())
            ->where('is_published', true)
            ->orderBy('starts_at')
            ->limit(3)
            ->get()
            ->map(fn (ClubEvent $item) => $this->formatEvent($item, $item->club))
            ->all();

        return view('public.agenda.show', [
            'event' => $this->formatEvent($event, $event->club),
            'related' => $related,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function leadership(): array
    {
        $page = Page::query()
            ->where('slug', 'sambutan-pimpinan')
            ->where('is_published', true)
            ->first();

        $paragraphs = $this->paragraphs($page?->content ?? '');

        return [
            'eyebrow' => 'Sambutan Pimpinan',
            'headline' => $page?->title ?: 'Sambutan Pimpinan',
            'quote' => $paragraphs[0] ?? '',
            'body' => $paragraphs[1] ?? '',
            'name' => 'Bidang Kemahasiswaan',
            'role' => 'Wakil Direktur III Bidang Kemahasiswaan dan Kerja Sama',
            'image_url' => Media::url($page?->image, 'images/sambutan_pimpinan.jpg'),
        ];
    }

    /**
     * @return array{0: string, 1: array<int, string>}
     */
    private function parseVisiMisi(string $content): array
    {
        $content = trim(str_replace(["\r\n", "\r"], "\n", $content));

        if ($content === '') {
            return ['', []];
        }

        $vision = '';
        $missions = [];

        if (preg_match('/Visi\s*:\s*(.+?)(?:\n\s*Misi\s*:|$)/is', $content, $matches)) {
            $vision = trim($matches[1]);
        }

        if (preg_match('/Misi\s*:\s*(.+)$/is', $content, $matches)) {
            $lines = preg_split('/\n+/', trim($matches[1])) ?: [];

            foreach ($lines as $line) {
                $line = trim((string) $line);

                if ($line === '') {
                    continue;
                }

                $line = preg_replace('/^\s*(?:\d+[.)]|[-*])\s*/', '', $line) ?? $line;
                $line = trim($line);

                if ($line !== '') {
                    $missions[] = $line;
                }
            }
        }

        if ($vision === '') {
            $paragraphs = $this->paragraphs($content);
            $vision = $paragraphs[0] ?? $content;
        }

        return [$vision, $missions];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPost(Post $post): array
    {
        $date = $post->published_at ?? $post->created_at;

        return [
            'slug' => $post->slug,
            'category' => $post->category ?: 'Umum',
            'date' => $date?->toDateString(),
            'date_short' => DateFormat::short($date),
            'date_long' => DateFormat::long($date),
            'title' => $post->title,
            'excerpt' => $this->excerpt($post),
            'image' => $post->image,
            'image_url' => $post->image_url ?? Media::url('images/hero_poliban_kampus.jpg'),
            'image_alt' => $post->title,
            'author' => $post->user?->name ?? 'Humas Kemahasiswaan Poliban',
            'body' => $this->paragraphs($post->body ?? ''),
            'url' => route('news.show', $post->slug),
        ];
    }

    private function excerpt(Post $post): string
    {
        if (filled($post->excerpt)) {
            return (string) $post->excerpt;
        }

        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $post->body)) ?? ''), 160);
    }

    /**
     * @return array<int, string>
     */
    private function paragraphs(string $text): array
    {
        $parts = preg_split('/\R\s*\R/u', trim(str_replace(["\r\n", "\r"], "\n", $text))) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $part) => $part !== ''));
    }

    /**
     * @return array<string, mixed>
     */
    private function formatEvent(ClubEvent $event, ?Club $club = null): array
    {
        $club ??= $event->club;

        return [
            'slug' => $event->slug,
            'title' => $event->title,
            'description' => $event->description,
            'paragraphs' => $this->paragraphs($event->description ?? ''),
            'location' => $event->location ?: 'Lokasi belum ditentukan',
            'date' => $event->starts_at?->toDateString(),
            'day' => DateFormat::day($event->starts_at),
            'month_short' => DateFormat::monthShort($event->starts_at),
            'date_short' => DateFormat::short($event->starts_at),
            'date_long' => DateFormat::long($event->starts_at),
            'time_range' => DateFormat::timeRange($event->starts_at, $event->ends_at),
            'url' => route('agenda.show', $event->slug),
            'club' => $club === null ? null : [
                'name' => $club->name,
                'slug' => $club->slug,
                'field' => $club->field,
                'url' => route('clubs.show', $club->slug),
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function studyProgramsList(): array
    {
        return StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (StudyProgram $program) => [
                'name' => $program->name,
                'slug' => $program->slug,
                'degree' => $program->degree,
                'icon' => $program->icon ?: 'school',
                'accreditation' => $program->accreditation ?: '-',
                'description' => $program->description,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function studyProgramGroups(): array
    {
        $programs = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('degree');

        $icons = ['D3' => 'school', 'D4' => 'workspace_premium', 'S1' => 'account_balance', 'S2' => 'science'];

        return $programs->take(3)->map(function (Collection $items, string $degree) use ($icons) {
            $names = $items->pluck('name')->all();

            return [
                'icon' => $icons[$degree] ?? 'school',
                'degree' => $degree,
                'name' => 'Program Studi '.$degree,
                'description' => implode(', ', $names).'.',
            ];
        })->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function facilitiesList(): array
    {
        return Facility::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Facility $facility) => [
                'name' => $facility->name,
                'slug' => $facility->slug,
                'icon' => $facility->icon ?: 'apartment',
                'description' => $facility->description,
                'image_url' => $facility->image_url,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function testimonials(): array
    {
        return Testimonial::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (Testimonial $testimonial) {
                $initials = $testimonial->initials;

                if (blank($initials)) {
                    $words = preg_split('/\s+/', trim($testimonial->name)) ?: [];
                    $initials = collect($words)->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
                }

                return [
                    'quote' => $testimonial->quote,
                    'name' => $testimonial->name,
                    'role' => $testimonial->role,
                    'initials' => $initials,
                ];
            })
            ->all();
    }
}
