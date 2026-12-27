<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $pages = Page::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('slug', "%{$search}%");
                });
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.create', [
            'page' => new Page(['is_published' => true]),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'uploads/pages');
        }

        Page::query()->create($data);

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            Media::delete($page->image);
            $data['image'] = Media::store($request->file('image'), 'uploads/pages');
        } elseif ($request->boolean('remove_image')) {
            Media::delete($page->image);
            $data['image'] = null;
        }

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        Media::delete($page->image);
        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PageRequest $request): array
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
