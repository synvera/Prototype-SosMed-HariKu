<?php

namespace App\Http\Controllers;

use App\Http\Requests\Comment\StoreCommentRequest;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\Post;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    use AuthorizesRequests;

    public function store(StoreCommentRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('view', $post);

        $validated = $request->validated();

        Comment::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'body' => $validated['body'],
        ]);

        return back()->with('status', 'Komentar berhasil ditambahkan.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('status', 'Komentar berhasil dihapus.');
    }

    public function storeLike(Request $request, Comment $comment): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $comment);

        CommentLike::firstOrCreate([
            'user_id' => $request->user()->id,
            'comment_id' => $comment->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => true,
                'likes_count' => $comment->likes()->count(),
            ]);
        }

        return back();
    }

    public function destroyLike(Request $request, Comment $comment): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $comment);

        CommentLike::where('user_id', $request->user()->id)
            ->where('comment_id', $comment->id)
            ->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => false,
                'likes_count' => $comment->likes()->count(),
            ]);
        }

        return back();
    }
}