<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $viewerId = $request->user()->id;

        $posts = Post::query()
            ->publicOnly()
            ->with(['user', 'media'])
            ->withCount(['likes', 'comments'])
            ->withExists([
                'likes as is_liked' => fn ($query) => $query->where('user_id', $viewerId),
                'saves as is_saved' => fn ($query) => $query->where('user_id', $viewerId),
            ])
            ->latest()
            ->paginate(10);

        return view('home.index', [
            'posts' => $posts,
        ]);
    }
}