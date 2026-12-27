<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClubRequest;
use App\Models\Club;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClubController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $clubs = Club::query()
            ->withCount('events')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('name', "%{$search}%")
                        ->orWhereLike('field', "%{$search}%")
                        ->orWhereLike('description', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.clubs.index', [
            'clubs' => $clubs,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.clubs.create', [
            'club' => new Club(['is_active' => true]),
        ]);
    }

    public function store(ClubRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'uploads/ukm');
        }

        Club::query()->create($data);

        return redirect()->route('admin.clubs.index')->with('status', 'UKM berhasil ditambahkan.');
    }

    public function edit(Club $club): View
    {
        return view('admin.clubs.edit', [
            'club' => $club,
        ]);
    }

    public function update(ClubRequest $request, Club $club): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            Media::delete($club->image);
            $data['image'] = Media::store($request->file('image'), 'uploads/ukm');
        } elseif ($request->boolean('remove_image')) {
            Media::delete($club->image);
            $data['image'] = null;
        }

        $club->update($data);

        return redirect()->route('admin.clubs.index')->with('status', 'UKM berhasil diperbarui.');
    }

    public function destroy(Club $club): RedirectResponse
    {
        Media::delete($club->image);
        $club->events()->delete();
        $club->delete();

        return redirect()->route('admin.clubs.index')->with('status', 'UKM berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(ClubRequest $request): array
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
