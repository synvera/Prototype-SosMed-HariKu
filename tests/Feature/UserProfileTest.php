<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_log_out_from_their_profile(): void
    {
        $owner = User::factory()->create(['username' => 'kahfi']);

        $this->actingAs($owner)
            ->get(route('profile.show', 'kahfi'))
            ->assertOk()
            ->assertSee('Keluar')
            ->assertSee(route('logout'));
    }

    public function test_owner_can_view_all_four_profile_tabs(): void
    {
        $owner = User::factory()->create(['username' => 'kahfi']);
        $otherUser = User::factory()->create();

        $publicPost = Post::factory()->create([
            'user_id' => $owner->id,
            'caption' => 'Postingan Publik Kahfi',
            'visibility' => 'public',
        ]);

        $privatePost = Post::factory()->privatePost()->create([
            'user_id' => $owner->id,
            'caption' => 'Catatan Rahasia Kahfi',
        ]);

        $likedPost = Post::factory()->create([
            'user_id' => $otherUser->id,
            'caption' => 'Postingan yang Disukai',
            'visibility' => 'public',
        ]);
        $owner->likedPosts()->attach($likedPost->id);

        $savedPost = Post::factory()->create([
            'user_id' => $otherUser->id,
            'caption' => 'Postingan yang Disimpan',
            'visibility' => 'public',
        ]);
        $owner->savedPosts()->attach($savedPost->id);

        // Tab Public
        $this->actingAs($owner)
            ->get(route('profile.show', ['user' => 'kahfi', 'tab' => 'public']))
            ->assertOk()
            ->assertSee('Postingan Publik Kahfi')
            ->assertDontSee('Catatan Rahasia Kahfi');

        // Tab Private
        $this->actingAs($owner)
            ->get(route('profile.show', ['user' => 'kahfi', 'tab' => 'private']))
            ->assertOk()
            ->assertSee('Catatan Rahasia Kahfi');

        // Tab Liked
        $this->actingAs($owner)
            ->get(route('profile.show', ['user' => 'kahfi', 'tab' => 'liked']))
            ->assertOk()
            ->assertSee('Postingan yang Disukai');

        // Tab Saved
        $this->actingAs($owner)
            ->get(route('profile.show', ['user' => 'kahfi', 'tab' => 'saved']))
            ->assertOk()
            ->assertSee('Postingan yang Disimpan');
    }

    public function test_other_user_can_view_public_tab_but_is_forbidden_from_private_liked_and_saved_tabs(): void
    {
        $owner = User::factory()->create(['username' => 'kahfi']);
        $visitor = User::factory()->create(['username' => 'nadia']);

        Post::factory()->create([
            'user_id' => $owner->id,
            'caption' => 'Karya Publik Kahfi',
            'visibility' => 'public',
        ]);

        Post::factory()->privatePost()->create([
            'user_id' => $owner->id,
            'caption' => 'Draft Rahasia Kahfi',
        ]);

        // Visitor boleh melihat tab public
        $this->actingAs($visitor)
            ->get(route('profile.show', ['user' => 'kahfi', 'tab' => 'public']))
            ->assertOk()
            ->assertSee('Karya Publik Kahfi')
            ->assertDontSee('Draft Rahasia Kahfi');

        // Visitor ditolak (403) pada tab private, liked, dan saved
        $this->actingAs($visitor)
            ->get(route('profile.show', ['user' => 'kahfi', 'tab' => 'private']))
            ->assertForbidden();

        $this->actingAs($visitor)
            ->get(route('profile.show', ['user' => 'kahfi', 'tab' => 'liked']))
            ->assertForbidden();

        $this->actingAs($visitor)
            ->get(route('profile.show', ['user' => 'kahfi', 'tab' => 'saved']))
            ->assertForbidden();
    }

    public function test_user_can_update_profile_and_upload_avatar_replacing_old_one(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'username' => 'namalama',
            'bio' => 'Bio lama',
        ]);

        $firstAvatar = UploadedFile::fake()->image('avatar1.jpg', 300, 300);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Kahfi Baru',
                'username' => 'kahfi_baru',
                'bio' => 'Bio baru yang minimalis.',
                'avatar' => $firstAvatar,
            ])
            ->assertRedirect(route('profile.show', 'kahfi_baru'));

        $user->refresh();
        $this->assertEquals('Kahfi Baru', $user->name);
        $this->assertEquals('kahfi_baru', $user->username);
        $this->assertEquals('Bio baru yang minimalis.', $user->bio);
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);

        $oldAvatarPath = $user->avatar;
        $secondAvatar = UploadedFile::fake()->image('avatar2.png', 300, 300);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Kahfi Baru',
                'username' => 'kahfi_baru',
                'bio' => 'Bio baru yang minimalis.',
                'avatar' => $secondAvatar,
            ])
            ->assertRedirect(route('profile.show', 'kahfi_baru'));

        $user->refresh();
        Storage::disk('public')->assertMissing($oldAvatarPath);
        Storage::disk('public')->assertExists($user->avatar);
    }

    public function test_profile_update_validates_unique_username_but_allows_own_username(): void
    {
        $userA = User::factory()->create(['username' => 'kahfi']);
        $userB = User::factory()->create(['username' => 'nadia']);

        // Mengubah ke username milik userB harus gagal
        $this->actingAs($userA)
            ->patch(route('profile.update'), [
                'name' => 'Kahfi',
                'username' => 'nadia',
                'bio' => '',
            ])
            ->assertSessionHasErrors(['username']);

        // Mempertahankan username sendiri (kahfi) harus berhasil
        $this->actingAs($userA)
            ->patch(route('profile.update'), [
                'name' => 'Kahfi Updated',
                'username' => 'kahfi',
                'bio' => 'Tetap pakai username lama',
            ])
            ->assertRedirect(route('profile.show', 'kahfi'));
    }
}
