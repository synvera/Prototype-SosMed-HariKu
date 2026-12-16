<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostInteractionController extends Controller
{
    use AuthorizesRequests;

    public function storeLike(Request $request, Post $post): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $post);

        $request->user()->likedPosts()->syncWithoutDetaching([$post->id]);

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => true,
                'likes_count' => $post->likes()->count(),
            ]);
        }

        return back();
    }

    public function destroyLike(Request $request, Post $post): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $post);

        $request->user()->likedPosts()->detach($post->id);

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => false,
                'likes_count' => $post->likes()->count(),
            ]);
        }

        return back();
    }

    public function storeSave(Request $request, Post $post): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $post);

        $request->user()->savedPosts()->syncWithoutDetaching([$post->id]);

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => true,
            ]);
        }

        return back();
    }

    public function destroySave(Request $request, Post $post): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $post);

        $request->user()->savedPosts()->detach($post->id);

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => false,
            ]);
        }

        return back();
    }
}