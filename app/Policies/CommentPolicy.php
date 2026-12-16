<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function view(User $user, Comment $comment): bool
    {
        $post = $comment->post;

        if ($post->visibility === 'public') {
            return true;
        }

        return $post->user_id === $user->id;
    }

    public function delete(User $user, Comment $comment): bool
    {
        // Penulis komentar atau pemilik postingan berhak menghapus komentar
        return $user->id === $comment->user_id
            || $user->id === $comment->post->user_id;
    }
}