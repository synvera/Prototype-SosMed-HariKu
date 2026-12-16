<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $viewer = $request->user();
        $viewerId = $viewer->id;
        $rawQuery = trim((string) $request->query('q', ''));
        $query = mb_substr($rawQuery, 0, 100);

        if ($query !== '') {
            $escaped = addcslashes($query, '%_\\');
            $likeTerm = "%{$escaped}%";

            $users = User::query()
                ->where(function ($q) use ($likeTerm) {
                    $q->where('username', 'like', $likeTerm)
                        ->orWhere('name', 'like', $likeTerm);
                })
                ->withCount('followers')
                ->withExists([
                    'followers as is_followed' => fn ($q) => $q->where('follower_id', $viewerId),
                ])
                ->orderBy('username')
                ->limit(15)
                ->get();

            $posts = Post::query()
                ->publicOnly()
                ->where('caption', 'like', $likeTerm)
                ->with(['user', 'media'])
                ->withCount(['likes', 'comments'])
                ->withExists([
                    'likes as is_liked' => fn ($q) => $q->where('user_id', $viewerId),
                    'saves as is_saved' => fn ($q) => $q->where('user_id', $viewerId),
                ])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        } else {
            // Mode Discovery awal saat kolom pencarian kosong: 3 akun acak & 2 postingan acak
            $users = User::query()
                ->where('id', '!=', $viewerId)
                ->withCount('followers')
                ->withExists([
                    'followers as is_followed' => fn ($q) => $q->where('follower_id', $viewerId),
                ])
                ->inRandomOrder()
                ->limit(3)
                ->get();

            $posts = Post::query()
                ->publicOnly()
                ->with(['user', 'media'])
                ->withCount(['likes', 'comments'])
                ->withExists([
                    'likes as is_liked' => fn ($q) => $q->where('user_id', $viewerId),
                    'saves as is_saved' => fn ($q) => $q->where('user_id', $viewerId),
                ])
                ->inRandomOrder()
                ->limit(2)
                ->get();
        }

        return view('search.index', [
            'query' => $query,
            'users' => $users,
            'posts' => $posts,
        ]);
    }
}