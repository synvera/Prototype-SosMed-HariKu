<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\Follow;
use App\Models\Like;
use App\Models\Post;
use App\Models\Save;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_and_posts_relationships_and_visibility_scopes(): void
    {
        $userA = User::factory()->create(['username' => 'user_a']);
        $userB = User::factory()->create(['username' => 'user_b']);

        $publicPost = Post::factory()->create([
            'user_id' => $userA->id,
            'visibility' => 'public',
        ]);

        $privatePost = Post::factory()->privatePost()->create([
            'user_id' => $userA->id,
        ]);

        $publicPost->media()->create([
            'file_path' => 'posts/test.jpg',
            'media_type' => 'image',
            'mime_type' => 'image/jpeg',
            'sort_order' => 0,
        ]);

        $this->assertCount(2, $userA->posts);
        $this->assertCount(1, $publicPost->media);

        // User B hanya boleh melihat postingan public milik User A
        $visibleToB = Post::visibleTo($userB)->get();
        $this->assertCount(1, $visibleToB);
        $this->assertEquals($publicPost->id, $visibleToB->first()->id);

        // User A boleh melihat keduanya (public + private miliknya)
        $visibleToA = Post::visibleTo($userA)->get();
        $this->assertCount(2, $visibleToA);
    }

    public function test_like_and_save_are_independent_and_prevent_duplicates(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        // Like tanpa Save
        Like::create(['user_id' => $user->id, 'post_id' => $post->id]);
        $this->assertCount(1, $user->likedPosts);
        $this->assertCount(0, $user->savedPosts);

        // Save tanpa memengaruhi Like
        Save::create(['user_id' => $user->id, 'post_id' => $post->id]);
        $this->assertCount(1, $user->fresh()->likedPosts);
        $this->assertCount(1, $user->fresh()->savedPosts);

        // Duplikasi Like harus ditolak database
        $this->expectException(QueryException::class);
        Like::create(['user_id' => $user->id, 'post_id' => $post->id]);
    }

    public function test_comments_replies_and_cascade_deletion(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'body' => 'Komentar utama',
        ]);

        $reply = Comment::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'parent_id' => $comment->id,
            'body' => 'Balasan komentar',
        ]);

        CommentLike::create([
            'user_id' => $user->id,
            'comment_id' => $comment->id,
        ]);

        $this->assertCount(1, $comment->replies);
        $this->assertEquals($reply->id, $comment->replies->first()->id);

        // Menghapus post harus menghapus media, komentar, balasan, dan like komentar secara otomatis
        $post->delete();

        $this->assertDatabaseCount('comments', 0);
        $this->assertDatabaseCount('comment_likes', 0);
    }

    public function test_follow_relationship_prevents_duplicates(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Follow::create([
            'follower_id' => $userA->id,
            'following_id' => $userB->id,
        ]);

        $this->assertTrue($userA->isFollowing($userB));
        $this->assertCount(1, $userB->followers);

        $this->expectException(QueryException::class);
        Follow::create([
            'follower_id' => $userA->id,
            'following_id' => $userB->id,
        ]);
    }
}