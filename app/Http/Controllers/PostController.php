<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Models\Post;
use App\Models\PostMedia;
use App\Services\MediaUploadService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly MediaUploadService $mediaUploadService
    ) {}

    public function create(): View
    {
        return view('posts.create');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $files = $request->file('media');
        $mediaCategory = $this->mediaUploadService->resolveMediaCategory($files);
        $storedMedia = $this->mediaUploadService->storeFiles($files);

        try {
            $post = DB::transaction(function () use ($request, $mediaCategory, $storedMedia) {
                $post = Post::create([
                    'user_id' => $request->user()->id,
                    'caption' => $request->input('caption'),
                    'visibility' => $request->input('visibility'),
                    'media_category' => $mediaCategory,
                ]);

                $post->media()->createMany($storedMedia);

                return $post;
            });
        } catch (\Throwable $e) {
            $this->mediaUploadService->deletePaths(array_column($storedMedia, 'file_path'));
            throw $e;
        }

        return redirect()
            ->route('posts.show', $post)
            ->with('status', 'Postingan berhasil diterbitkan.');
    }

    public function show(Request $request, Post $post): View
    {
        $this->authorize('view', $post);

        $viewerId = $request->user()->id;

        $post->load([
            'user',
            'media',
            'rootComments' => function ($query) use ($viewerId) {
                $query->with([
                    'user',
                    'replies' => fn ($q) => $q->with('user')
                        ->withCount('likes')
                        ->withExists(['likes as is_liked' => fn ($l) => $l->where('user_id', $viewerId)]),
                ])
                ->withCount('likes')
                ->withExists(['likes as is_liked' => fn ($l) => $l->where('user_id', $viewerId)])
                ->latest();
            },
        ])->loadCount(['likes', 'comments'])
          ->loadExists([
              'likes as is_liked' => fn ($q) => $q->where('user_id', $viewerId),
              'saves as is_saved' => fn ($q) => $q->where('user_id', $viewerId),
          ]);

        return view('posts.show', [
            'post' => $post,
            'isOwner' => $viewerId === $post->user_id,
        ]);
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        $post->load('media');

        return view('posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $validated = $request->validated();
        $deletedIds = collect($validated['deleted_media'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $post->load('media');

        if ($deletedIds->isNotEmpty()) {
            $remainingCount = $post->media->count() - $deletedIds->count();

            if ($remainingCount < 1) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'deleted_media' => 'Postingan harus menyisakan minimal 1 foto/media.',
                    ]);
            }
        }

        $deletedPaths = [];

        DB::transaction(function () use ($post, $validated, $deletedIds, &$deletedPaths) {
            if ($deletedIds->isNotEmpty()) {
                $toDelete = $post->media->whereIn('id', $deletedIds);
                $deletedPaths = $toDelete->pluck('file_path')->all();

                $post->media()->whereIn('id', $deletedIds)->delete();
                $post->load('media');

                $remainingImages = $post->media->filter(fn ($m) => $m->isImage());
                $remainingVideos = $post->media->filter(fn ($m) => $m->isVideo());

                if ($remainingVideos->isNotEmpty() && $remainingImages->isEmpty()) {
                    $post->media_category = 'video';
                } elseif ($remainingImages->count() > 1) {
                    $post->media_category = 'carousel';
                } else {
                    $post->media_category = 'photo';
                }
            }

            $post->fill([
                'caption' => $validated['caption'] ?? null,
                'visibility' => $validated['visibility'],
            ]);

            $post->save();
        });

        if ($deletedPaths !== []) {
            $this->mediaUploadService->deletePaths($deletedPaths);
        }

        return redirect()
            ->route('posts.show', $post)
            ->with('status', 'Postingan berhasil diperbarui.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $filePaths = $post->media()->pluck('file_path')->all();

        DB::transaction(function () use ($post) {
            $post->delete();
        });

        $this->mediaUploadService->deletePaths($filePaths);

        return redirect()
            ->route('profile.show', $request->user()->username)
            ->with('status', 'Postingan berhasil dihapus.');
    }

    public function downloadMedia(Post $post, PostMedia $media): StreamedResponse
    {
        $this->authorize('downloadMedia', [$post, $media]);

        if (! Storage::disk('public')->exists($media->file_path)) {
            abort(404, 'File media tidak ditemukan.');
        }

        $extension = pathinfo($media->file_path, PATHINFO_EXTENSION);
        $downloadName = "hariku-post-{$post->id}-" . ($media->sort_order + 1) . ($extension ? ".{$extension}" : '');

        return Storage::disk('public')->download($media->file_path, $downloadName);
    }
}