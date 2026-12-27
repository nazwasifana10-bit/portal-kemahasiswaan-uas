<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $slides = HeroSlide::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('badge', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-slides.create', [
            'slide' => new HeroSlide(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'uploads/hero');
        }

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.edit', [
            'slide' => $heroSlide,
        ]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            Media::delete($heroSlide->image);
            $data['image'] = Media::store($request->file('image'), 'uploads/hero');
        } elseif ($request->boolean('remove_image')) {
            Media::delete($heroSlide->image);
            $data['image'] = null;
        }

        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        Media::delete($heroSlide->image);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(HeroSlideRequest $request): array
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
