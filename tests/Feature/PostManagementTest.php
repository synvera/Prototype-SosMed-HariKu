<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_single_photo_carousel_and_video_posts(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // 1. Single Photo
        $photo = UploadedFile::fake()->image('single.jpg', 800, 600);
        $this->actingAs($user)
            ->post(route('posts.store'), [
                'caption' => 'Foto tunggal monokrom',
                'visibility' => 'public',
                'media' => [$photo],
            ])
            ->assertRedirect();

        $singlePost = Post::where('caption', 'Foto tunggal monokrom')->firstOrFail();
        $this->assertEquals('photo', $singlePost->media_category);
        $this->assertCount(1, $singlePost->media);
        Storage::disk('public')->assertExists($singlePost->media->first()->file_path);

        // 2. Carousel (Multiple Photos)
        $slide1 = UploadedFile::fake()->image('slide1.png', 800, 800);
        $slide2 = UploadedFile::fake()->image('slide2.webp', 800, 800);
        $this->actingAs($user)
            ->post(route('posts.store'), [
                'caption' => 'Rangkaian foto carousel',
                'visibility' => 'public',
                'media' => [$slide1, $slide2],
            ])
            ->assertRedirect();

        $carouselPost = Post::where('caption', 'Rangkaian foto carousel')->firstOrFail();
        $this->assertEquals('carousel', $carouselPost->media_category);
        $this->assertCount(2, $carouselPost->media);

        // 3. Video tunggal
        $video = UploadedFile::fake()->create('clip.mp4', 2048, 'video/mp4');
        $this->actingAs($user)
            ->post(route('posts.store'), [
                'caption' => 'Video singkat',
                'visibility' => 'public',
                'media' => [$video],
            ])
            ->assertRedirect();

        $videoPost = Post::where('caption', 'Video singkat')->firstOrFail();
        $this->assertEquals('video', $videoPost->media_category);
        $this->assertEquals('video', $videoPost->media->first()->media_type);
    }

    public function test_invalid_file_types_or_mixed_video_uploads_are_rejected(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // File berbahaya (PDF/EXE) ditolak
        $malicious = UploadedFile::fake()->create('script.pdf', 100, 'application/pdf');
        $this->actingAs($user)
            ->post(route('posts.store'), [
                'caption' => 'Coba upload PDF',
                'visibility' => 'public',
                'media' => [$malicious],
            ])
            ->assertSessionHasErrors(['media.0']);

        // Video digabung dengan foto ditolak
        $video = UploadedFile::fake()->create('clip.mp4', 1024, 'video/mp4');
        $photo = UploadedFile::fake()->image('pic.jpg');
        $this->actingAs($user)
            ->post(route('posts.store'), [
                'caption' => 'Campur video dan foto',
                'visibility' => 'public',
                'media' => [$video, $photo],
            ])
            ->assertSessionHasErrors(['media']);
    }

    public function test_private_post_is_strictly_protected_from_other_users(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['username' => 'owner']);
        $stranger = User::factory()->create(['username' => 'stranger']);

        $photo = UploadedFile::fake()->image('secret.jpg');
        $this->actingAs($owner)->post(route('posts.store'), [
            'caption' => 'Postingan Private Rahasia',
            'visibility' => 'private',
            'media' => [$photo],
        ]);

        $privatePost = Post::where('caption', 'Postingan Private Rahasia')->firstOrFail();
        $media = $privatePost->media->first();

        // Pemilik bisa melihat detail dan mengunduh foto private miliknya
        $this->actingAs($owner)->get(route('posts.show', $privatePost))->assertOk();
        $this->actingAs($owner)->get(route('posts.media.download', [$privatePost, $media]))->assertOk();

        // Pengguna lain ditolak (403) saat akses detail, edit, hapus, maupun download
        $this->actingAs($stranger)->get(route('posts.show', $privatePost))->assertForbidden();
        $this->actingAs($stranger)->get(route('posts.edit', $privatePost))->assertForbidden();
        $this->actingAs($stranger)->patch(route('posts.update', $privatePost), [
            'caption' => 'Hacked',
            'visibility' => 'public',
        ])->assertForbidden();
        $this->actingAs($stranger)->delete(route('posts.destroy', $privatePost))->assertForbidden();
        $this->actingAs($stranger)->get(route('posts.media.download', [$privatePost, $media]))->assertForbidden();
    }

    public function test_photo_can_be_downloaded_but_video_download_is_forbidden(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $viewer = User::factory()->create();

        // Buat post foto
        $photo = UploadedFile::fake()->image('photo.jpg');
        $this->actingAs($owner)->post(route('posts.store'), [
            'caption' => 'Foto Publik',
            'visibility' => 'public',
            'media' => [$photo],
        ]);
        $photoPost = Post::where('caption', 'Foto Publik')->firstOrFail();

        // Buat post video
        $video = UploadedFile::fake()->create('video.mp4', 1024, 'video/mp4');
        $this->actingAs($owner)->post(route('posts.store'), [
            'caption' => 'Video Publik',
            'visibility' => 'public',
            'media' => [$video],
        ]);
        $videoPost = Post::where('caption', 'Video Publik')->firstOrFail();

        // Foto boleh diunduh oleh viewer dan tombol download tampil
        $this->actingAs($viewer)
            ->get(route('posts.show', $photoPost))
            ->assertOk()
            ->assertSee('Download Foto');

        $this->actingAs($viewer)
            ->get(route('posts.media.download', [$photoPost, $photoPost->media->first()]))
            ->assertOk();

        // Video tidak menampilkan tombol download dan route download membalas 403
        $this->actingAs($viewer)
            ->get(route('posts.show', $videoPost))
            ->assertOk()
            ->assertDontSee('Download Foto');

        $this->actingAs($viewer)
            ->get(route('posts.media.download', [$videoPost, $videoPost->media->first()]))
            ->assertForbidden();
    }

    public function test_owner_can_edit_and_delete_post_removing_physical_files(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['username' => 'kahfi']);

        $photo = UploadedFile::fake()->image('deleteme.jpg');
        $this->actingAs($owner)->post(route('posts.store'), [
            'caption' => 'Caption Awal',
            'visibility' => 'public',
            'media' => [$photo],
        ]);

        $post = Post::where('caption', 'Caption Awal')->firstOrFail();
        $storedPath = $post->media->first()->file_path;
        Storage::disk('public')->assertExists($storedPath);

        // Edit caption & ubah visibilitas ke private
        $this->actingAs($owner)
            ->patch(route('posts.update', $post), [
                'caption' => 'Caption Diperbarui',
                'visibility' => 'private',
            ])
            ->assertRedirect(route('posts.show', $post));

        $this->assertEquals('Caption Diperbarui', $post->fresh()->caption);
        $this->assertEquals('private', $post->fresh()->visibility);

        // Hapus postingan -> record DB & file fisik di storage ikut terhapus
        $this->actingAs($owner)
            ->delete(route('posts.destroy', $post))
            ->assertRedirect(route('profile.show', 'kahfi'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertDatabaseCount('post_media', 0);
        Storage::disk('public')->assertMissing($storedPath);
    }
}