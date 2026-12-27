<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClubEventRequest;
use App\Models\Club;
use App\Models\ClubEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClubEventController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $clubId = (string) $request->query('club_id', '');

        $events = ClubEvent::query()
            ->with('club')
            ->when($clubId !== '', fn ($query) => $query->where('club_id', $clubId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('location', "%{$search}%")
                        ->orWhereHas('club', fn ($club) => $club->whereLike('name', "%{$search}%"));
                });
            })
            ->orderBy('starts_at')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.club-events.index', [
            'events' => $events,
            'clubs' => Club::query()->orderBy('name')->get(),
            'search' => $search,
            'clubId' => $clubId,
        ]);
    }

    public function create(): View
    {
        return view('admin.club-events.create', [
            'event' => new ClubEvent([
                'is_published' => true,
                'starts_at' => now()->addDay()->setTime(9, 0),
                'ends_at' => now()->addDay()->setTime(12, 0),
            ]),
            'clubs' => Club::query()->orderBy('name')->get(),
        ]);
    }

    public function store(ClubEventRequest $request): RedirectResponse
    {
        ClubEvent::query()->create($this->payload($request));

        return redirect()->route('admin.club-events.index')->with('status', 'Kegiatan UKM berhasil ditambahkan.');
    }

    public function edit(ClubEvent $clubEvent): View
    {
        return view('admin.club-events.edit', [
            'event' => $clubEvent,
            'clubs' => Club::query()->orderBy('name')->get(),
        ]);
    }

    public function update(ClubEventRequest $request, ClubEvent $clubEvent): RedirectResponse
    {
        $clubEvent->update($this->payload($request));

        return redirect()->route('admin.club-events.index')->with('status', 'Kegiatan UKM berhasil diperbarui.');
    }

    public function destroy(ClubEvent $clubEvent): RedirectResponse
    {
        $clubEvent->delete();

        return redirect()->route('admin.club-events.index')->with('status', 'Kegiatan UKM berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(ClubEventRequest $request): array
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
