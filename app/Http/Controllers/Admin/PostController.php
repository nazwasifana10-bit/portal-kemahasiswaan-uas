<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $type = $this->resolveType($request);
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $posts = Post::query()
            ->with('user')
            ->where('type', $type)
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('excerpt', "%{$search}%")
                        ->orWhereLike('category', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'search' => $search,
            'status' => $status,
            'type' => $type,
            'label' => $this->label($type),
        ]);
    }

    public function create(Request $request): View
    {
        $type = $this->resolveType($request);

        return view('admin.posts.create', [
            'post' => new Post([
                'status' => Post::STATUS_DRAFT,
                'category' => $type === Post::TYPE_PENGUMUMAN ? 'Pengumuman' : 'Prestasi',
            ]),
            'type' => $type,
            'label' => $this->label($type),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $type = $this->resolveType($request);
        $data = $this->payload($request);
        $data['type'] = $type;
        $data['user_id'] = $request->user()->id;

        if ($data['status'] === Post::STATUS_PUBLISHED && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'uploads/'.$type);
        }

        Post::query()->create($data);

        return redirect()->route("admin.{$type}.index")->with('status', $this->label($type).' berhasil ditambahkan.');
    }

    public function edit(Request $request, Post $post): View
    {
        $type = $this->resolveType($request);
        abort_unless($post->type === $type, 404);

        return view('admin.posts.edit', [
            'post' => $post,
            'type' => $type,
            'label' => $this->label($type),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $type = $this->resolveType($request);
        abort_unless($post->type === $type, 404);

        $data = $this->payload($request);

        if ($data['status'] === Post::STATUS_PUBLISHED && blank($data['published_at'] ?? null)) {
            $data['published_at'] = $post->published_at ?? now();
        }

        if ($request->hasFile('image')) {
            Media::delete($post->image);
            $data['image'] = Media::store($request->file('image'), 'uploads/'.$type);
        } elseif ($request->boolean('remove_image')) {
            Media::delete($post->image);
            $data['image'] = null;
        }

        $post->update($data);

        return redirect()->route("admin.{$type}.index")->with('status', $this->label($type).' berhasil diperbarui.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $type = $this->resolveType($request);
        abort_unless($post->type === $type, 404);

        Media::delete($post->image);
        $post->delete();

        return redirect()->route("admin.{$type}.index")->with('status', $this->label($type).' berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PostRequest $request): array
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);

        return $data;
    }

    private function resolveType(Request $request): string
    {
        return $request->routeIs('admin.pengumuman.*') ? Post::TYPE_PENGUMUMAN : Post::TYPE_BERITA;
    }

    private function label(string $type): string
    {
        return $type === Post::TYPE_PENGUMUMAN ? 'Pengumuman' : 'Berita';
    }
}
