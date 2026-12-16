<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostInteractionTest extends TestCase
{
    use RefreshDatabase;

    public function test_like_and_save_are_completely_independent_and_idempotent(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['visibility' => 'public']);

        // 1. Like postingan -> Save tidak ikut aktif
        $this->actingAs($user)
            ->postJson(route('posts.like', $post))
            ->assertOk()
            ->assertJson(['liked' => true, 'likes_count' => 1]);

        // Panggil Like dua kali tidak membuat duplikasi
        $this->actingAs($user)->postJson(route('posts.like', $post));
        $this->assertDatabaseCount('likes', 1);
        $this->assertDatabaseCount('saves', 0);

        // 2. Save postingan -> Like tetap aktif
        $this->actingAs($user)
            ->postJson(route('posts.save', $post))
            ->assertOk()
            ->assertJson(['saved' => true]);

        $this->assertDatabaseCount('likes', 1);
        $this->assertDatabaseCount('saves', 1);

        // 3. Unlike postingan -> Save tetap tersimpan
        $this->actingAs($user)
            ->deleteJson(route('posts.unlike', $post))
            ->assertOk()
            ->assertJson(['liked' => false, 'likes_count' => 0]);

        $this->assertDatabaseCount('likes', 0);
        $this->assertDatabaseCount('saves', 1);

        // 4. Unsave postingan -> Saves bersih
        $this->actingAs($user)
            ->deleteJson(route('posts.unsave', $post))
            ->assertOk()
            ->assertJson(['saved' => false]);

        $this->assertDatabaseCount('saves', 0);
    }

    public function test_user_can_add_comment_reply_and_like_comment(): void
    {
        $author = User::factory()->create(['username' => 'author']);
        $commenter = User::factory()->create(['username' => 'commenter']);
        $post = Post::factory()->create(['user_id' => $author->id, 'visibility' => 'public']);

        // Tambah komentar utama
        $this->actingAs($commenter)
            ->post(route('posts.comments.store', $post), [
                'body' => 'Komentar pertama saya!',
            ])
            ->assertRedirect();

        $parentComment = Comment::where('body', 'Komentar pertama saya!')->firstOrFail();
        $this->assertNull($parentComment->parent_id);

        // Balas komentar utama
        $this->actingAs($author)
            ->post(route('posts.comments.store', $post), [
                'body' => 'Terima kasih sudah berkomentar!',
                'parent_id' => $parentComment->id,
            ])
            ->assertRedirect();

        $reply = Comment::where('parent_id', $parentComment->id)->firstOrFail();
        $this->assertEquals('Terima kasih sudah berkomentar!', $reply->body);

        // Tidak boleh membalas reply (menjaga struktur 1 tingkat parent-child)
        $this->actingAs($commenter)
            ->post(route('posts.comments.store', $post), [
                'body' => 'Balasan bertingkat dalam',
                'parent_id' => $reply->id,
            ])
            ->assertSessionHasErrors(['parent_id']);

        // Like dan Unlike komentar
        $this->actingAs($author)
            ->postJson(route('comments.like', $parentComment))
            ->assertOk()
            ->assertJson(['liked' => true, 'likes_count' => 1]);

        $this->actingAs($author)
            ->deleteJson(route('comments.unlike', $parentComment))
            ->assertOk()
            ->assertJson(['liked' => false, 'likes_count' => 0]);
    }

    public function test_comment_deletion_enforces_ownership_and_cascades_replies(): void
    {
        $postOwner = User::factory()->create();
        $commentOwner = User::factory()->create();
        $stranger = User::factory()->create();

        $post = Post::factory()->create(['user_id' => $postOwner->id, 'visibility' => 'public']);
        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $commentOwner->id,
            'body' => 'Komentar milik commentOwner',
        ]);
        $reply = Comment::create([
            'post_id' => $post->id,
            'user_id' => $postOwner->id,
            'parent_id' => $comment->id,
            'body' => 'Balasan',
        ]);

        // Orang asing dilarang menghapus komentar (403)
        $this->actingAs($stranger)
            ->delete(route('comments.destroy', $comment))
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);

        // Pemilik komentar berhak menghapus komentarnya (balasan ikut terhapus)
        $this->actingAs($commentOwner)
            ->delete(route('comments.destroy', $comment))
            ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
        $this->assertDatabaseMissing('comments', ['id' => $reply->id]);
    }

    public function test_stranger_cannot_like_save_or_comment_on_private_post(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $privatePost = Post::factory()->privatePost()->create(['user_id' => $owner->id]);

        $this->actingAs($stranger)->postJson(route('posts.like', $privatePost))->assertForbidden();
        $this->actingAs($stranger)->postJson(route('posts.save', $privatePost))->assertForbidden();
        $this->actingAs($stranger)->post(route('posts.comments.store', $privatePost), [
            'body' => 'Mencoba komentar di post private',
        ])->assertForbidden();
    }
}