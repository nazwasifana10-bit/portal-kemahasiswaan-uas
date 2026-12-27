<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $links = SiteLink::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('label', "%{$search}%")
                        ->orWhereLike('url', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.site-links.create', [
            'link' => new SiteLink(['is_active' => true, 'sort_order' => 0, 'icon' => 'open_in_new']),
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        SiteLink::query()->create($this->payload($request));

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        return view('admin.site-links.edit', [
            'link' => $siteLink,
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $siteLink->update($this->payload($request));

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(SiteLinkRequest $request): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
