<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FollowSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_follow_and_unfollow_another_user_and_updates_counts(): void
    {
        $alice = User::factory()->create(['username' => 'alice']);
        $bob = User::factory()->create(['username' => 'bob']);

        // Alice follow Bob (via JSON/AJAX)
        $this->actingAs($alice)
            ->postJson(route('users.follow', 'bob'))
            ->assertOk()
            ->assertJson([
                'following' => true,
                'followers_count' => 1,
            ]);

        $this->assertTrue($alice->isFollowing($bob));
        $this->assertEquals(1, $bob->followers()->count());
        $this->assertEquals(1, $alice->following()->count());

        // Cek tampilan profil Bob menampilkan hitungan Followers: 1
        $this->actingAs($alice)
            ->get(route('profile.show', 'bob'))
            ->assertOk()
            ->assertSee('Followers: 1')
            ->assertSee('Following (Unfollow)');

        // Alice unfollow Bob
        $this->actingAs($alice)
            ->deleteJson(route('users.unfollow', 'bob'))
            ->assertOk()
            ->assertJson([
                'following' => false,
                'followers_count' => 0,
            ]);

        $this->assertFalse($alice->fresh()->isFollowing($bob));
        $this->assertEquals(0, $bob->followers()->count());
    }

    public function test_user_cannot_follow_themselves(): void
    {
        $alice = User::factory()->create(['username' => 'alice']);

        $this->actingAs($alice)
            ->postJson(route('users.follow', 'alice'))
            ->assertStatus(422);

        $this->assertDatabaseCount('follows', 0);
    }

    public function test_duplicate_follow_requests_do_not_create_duplicate_rows(): void
    {
        $alice = User::factory()->create(['username' => 'alice']);
        $bob = User::factory()->create(['username' => 'bob']);

        $this->actingAs($alice)->post(route('users.follow', 'bob'));
        $this->actingAs($alice)->post(route('users.follow', 'bob'));

        $this->assertDatabaseCount('follows', 1);
        $this->assertEquals(1, $bob->followers()->count());
    }

    public function test_followers_and_following_lists_display_correct_users(): void
    {
        $alice = User::factory()->create(['name' => 'Alice Wonderland', 'username' => 'alice']);
        $bob = User::factory()->create(['name' => 'Bob Builder', 'username' => 'bob']);
        $charlie = User::factory()->create(['name' => 'Charlie Chaplin', 'username' => 'charlie']);

        // Alice mengikuti Bob, Charlie mengikuti Alice
        $alice->following()->attach($bob->id);
        $charlie->following()->attach($alice->id);

        // Daftar Followers Alice harus berisi Charlie, bukan Bob
        $this->actingAs($alice)
            ->get(route('profile.followers', 'alice'))
            ->assertOk()
            ->assertSee('Charlie Chaplin')
            ->assertDontSee('Bob Builder');

        // Daftar Following Alice harus berisi Bob, bukan Charlie
        $this->actingAs($alice)
            ->get(route('profile.following', 'alice'))
            ->assertOk()
            ->assertSee('Bob Builder')
            ->assertDontSee('Charlie Chaplin');
    }
}