<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $recentPosts = Post::query()
            ->with('user')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $stats = [
            'posts_published' => Post::query()->published()->where('type', Post::TYPE_BERITA)->count(),
            'announcements' => Post::query()->published()->where('type', Post::TYPE_PENGUMUMAN)->count(),
            'clubs' => Club::query()->count(),
            'events' => ClubEvent::query()->count(),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentPosts' => $recentPosts,
        ]);
    }
}
