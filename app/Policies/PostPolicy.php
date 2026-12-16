<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\PostMedia;
use App\Models\User;

class PostPolicy
{
    public function view(User $user, Post $post): bool
    {
        if ($post->visibility === 'public') {
            return true;
        }

        return $post->user_id === $user->id;
    }

    public function update(User $user, Post $post): bool
    {
        return $post->user_id === $user->id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $post->user_id === $user->id;
    }

    public function downloadMedia(User $user, Post $post, PostMedia $media): bool
    {
        // Media harus benar-benar milik postingan ini
        if ($media->post_id !== $post->id) {
            return false;
        }

        // Video dilarang diunduh melalui fitur download website
        if ($media->isVideo()) {
            return false;
        }

        // Pengguna harus berhak melihat postingan (public atau pemilik postingan private)
        return $this->view($user, $post);
    }
}