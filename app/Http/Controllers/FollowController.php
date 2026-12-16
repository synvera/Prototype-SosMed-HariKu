<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FollowController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $currentUser = $request->user();

        if ($currentUser->id === $user->id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Anda tidak dapat mengikuti akun Anda sendiri.',
                ], 422);
            }

            return back()->withErrors(['follow' => 'Anda tidak dapat mengikuti akun Anda sendiri.']);
        }

        // syncWithoutDetaching mencegah duplikasi relasi jika diklik berulang kali
        $currentUser->following()->syncWithoutDetaching([$user->id]);

        if ($request->expectsJson()) {
            return response()->json([
                'following' => true,
                'followers_count' => $user->followers()->count(),
            ]);
        }

        return back()->with('status', "Anda sekarang mengikuti @{$user->username}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $currentUser = $request->user();

        if ($currentUser->id === $user->id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Operasi tidak valid untuk akun Anda sendiri.',
                ], 422);
            }

            return back()->withErrors(['follow' => 'Operasi tidak valid untuk akun Anda sendiri.']);
        }

        $currentUser->following()->detach($user->id);

        if ($request->expectsJson()) {
            return response()->json([
                'following' => false,
                'followers_count' => $user->followers()->count(),
            ]);
        }

        return back()->with('status', "Anda berhenti mengikuti @{$user->username}.");
    }

    public function followers(Request $request, User $user): View
    {
        $viewerId = $request->user()->id;

        $users = $user->followers()
            ->withExists([
                'followers as is_followed_by_viewer' => fn ($query) => $query->where('follower_id', $viewerId),
            ])
            ->orderByPivot('created_at', 'desc')
            ->paginate(20);

        return view('profile.follows', [
            'profileUser' => $user,
            'type' => 'followers',
            'title' => 'Followers',
            'users' => $users,
        ]);
    }

    public function following(Request $request, User $user): View
    {
        $viewerId = $request->user()->id;

        $users = $user->following()
            ->withExists([
                'followers as is_followed_by_viewer' => fn ($query) => $query->where('follower_id', $viewerId),
            ])
            ->orderByPivot('created_at', 'desc')
            ->paginate(20);

        return view('profile.follows', [
            'profileUser' => $user,
            'type' => 'following',
            'title' => 'Following',
            'users' => $users,
        ]);
    }
}