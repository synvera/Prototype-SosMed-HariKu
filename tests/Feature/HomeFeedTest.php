<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeFeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_feed_displays_all_public_posts_even_from_unfollowed_users_and_hides_private_posts(): void
    {
        $viewer = User::factory()->create(['username' => 'viewer']);
        $followedUser = User::factory()->create(['username' => 'followed_user']);
        $unfollowedUser = User::factory()->create(['username' => 'unfollowed_user']);

        // Viewer hanya mengikuti followedUser
        $viewer->following()->attach($followedUser->id);

        // Postingan Public dari user yang di-follow
        Post::factory()->create([
            'user_id' => $followedUser->id,
            'caption' => 'Postingan Public dari Teman',
            'visibility' => 'public',
        ]);

        // Postingan Public dari user yang TIDAK di-follow (tetap wajib muncul di Home)
        Post::factory()->create([
            'user_id' => $unfollowedUser->id,
            'caption' => 'Postingan Public dari Pengguna Lain',
            'visibility' => 'public',
        ]);

        // Postingan Private milik orang lain (wajib disembunyikan)
        Post::factory()->privatePost()->create([
            'user_id' => $unfollowedUser->id,
            'caption' => 'Postingan Private Orang Lain',
        ]);

        // Postingan Private milik viewer sendiri (juga tidak muncul di Home Feed publik)
        Post::factory()->privatePost()->create([
            'user_id' => $viewer->id,
            'caption' => 'Postingan Private Milik Sendiri',
        ]);

        $this->actingAs($viewer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Postingan Public dari Teman')
            ->assertSee('Postingan Public dari Pengguna Lain')
            ->assertDontSee('Postingan Private Orang Lain')
            ->assertDontSee('Postingan Private Milik Sendiri');
    }

    public function test_home_feed_shows_correct_like_save_states_and_photo_only_download(): void
    {
        $viewer = User::factory()->create();
        $author = User::factory()->create();

        $photoPost = Post::factory()->create([
            'user_id' => $author->id,
            'caption' => 'Feed Foto Publik',
            'visibility' => 'public',
            'media_category' => 'photo',
        ]);
        $photoPost->media()->create([
            'file_path' => 'posts/feed-photo.jpg',
            'media_type' => 'image',
            'mime_type' => 'image/jpeg',
            'sort_order' => 0,
        ]);

        $videoPost = Post::factory()->create([
            'user_id' => $author->id,
            'caption' => 'Feed Video Publik',
            'visibility' => 'public',
            'media_category' => 'video',
        ]);
        $videoPost->media()->create([
            'file_path' => 'posts/feed-video.mp4',
            'media_type' => 'video',
            'mime_type' => 'video/mp4',
            'sort_order' => 0,
        ]);

        // Viewer menyukai photoPost, tetapi tidak men-save-nya
        $viewer->likedPosts()->attach($photoPost->id);

        $response = $this->actingAs($viewer)->get(route('home'));

        $response->assertOk()
            ->assertSee('Unlike (1)')
            ->assertSee('Save')
            ->assertSee('Download Foto');

        // Pastikan tautan download hanya ada untuk media foto, bukan untuk videoPost
        $response->assertDontSee(route('posts.media.download', [
            'post' => $videoPost->id,
            'media' => $videoPost->media->first()->id,
        ]));
    }

    public function test_home_feed_paginates_posts_correctly(): void
    {
        $viewer = User::factory()->create();
        $author = User::factory()->create();

        // Buat 12 postingan public dengan format nomor dua digit agar tidak saling substring
        for ($i = 1; $i <= 12; $i++) {
            $label = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Post::factory()->create([
                'user_id' => $author->id,
                'caption' => "Postingan Urutan #{$label}",
                'visibility' => 'public',
                'created_at' => now()->addMinutes($i),
            ]);
        }

        // Halaman 1 memuat postingan terbaru (#12), sedangkan postingan terlama (#01) berada di halaman 2
        $this->actingAs($viewer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Postingan Urutan #12')
            ->assertDontSee('Postingan Urutan #01');

        $this->actingAs($viewer)
            ->get(route('home', ['page' => 2]))
            ->assertOk()
            ->assertSee('Postingan Urutan #01');
    }
}