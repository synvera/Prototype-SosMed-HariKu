<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $viewer = $request->user();
        $isOwner = $viewer->id === $user->id;

        $activeTab = $request->query('tab', 'public');
        $allowedTabs = ['public', 'private', 'liked', 'saved'];

        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'public';
        }

        // Otorisasi ketat di backend: orang lain dilarang membuka tab private, liked, atau saved
        if (! $isOwner && $activeTab !== 'public') {
            abort(403, 'Anda tidak memiliki izin untuk melihat tab ini.');
        }

        // Hitung statistik profil
        $publicPostsCount = $user->posts()->publicOnly()->count();
        $followersCount = $user->followers()->count();
        $followingCount = $user->following()->count();
        $isFollowing = ! $isOwner && $viewer->isFollowing($user);

        // Ambil daftar postingan sesuai tab aktif
        $postsQuery = match ($activeTab) {
            'private' => $user->posts()->where('visibility', 'private')->latest(),
            'liked' => $user->likedPosts()->visibleTo($viewer)->orderByPivot('created_at', 'desc'),
            'saved' => $user->savedPosts()->visibleTo($viewer)->orderByPivot('created_at', 'desc'),
            default => $user->posts()->publicOnly()->latest(),
        };

        $posts = $postsQuery
            ->with(['user', 'media'])
            ->withCount(['likes', 'comments'])
            ->get();

        return view('profile.show', [
            'profileUser' => $user,
            'isOwner' => $isOwner,
            'activeTab' => $activeTab,
            'publicPostsCount' => $publicPostsCount,
            'followersCount' => $followersCount,
            'followingCount' => $followingCount,
            'isFollowing' => $isFollowing,
            'posts' => $posts,
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'bio' => $validated['bio'] ?? null,
        ];

        // Hapus foto profil jika diminta
        if ($request->boolean('remove_avatar') && $user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = null;
        }

        // Upload foto profil baru dan hapus file lama jika ada
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()
            ->route('profile.show', $user->username)
            ->with('status', 'Profil berhasil diperbarui.');
    }
}