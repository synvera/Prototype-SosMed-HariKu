<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_search_users_by_username_or_name(): void
    {
        $viewer = User::factory()->create(['username' => 'viewer', 'name' => 'Viewer Satu']);
        User::factory()->create(['username' => 'kahfi_dev', 'name' => 'Ahmad Kahfi']);
        User::factory()->create(['username' => 'siti_art', 'name' => 'Siti Nurhaliza']);

        // Cari berdasarkan username
        $this->actingAs($viewer)
            ->get(route('search.index', ['q' => 'kahfi']))
            ->assertOk()
            ->assertSee('kahfi_dev')
            ->assertSee('Ahmad Kahfi')
            ->assertDontSee('siti_art');

        // Cari berdasarkan nama lengkap
        $this->actingAs($viewer)
            ->get(route('search.index', ['q' => 'Nurhaliza']))
            ->assertOk()
            ->assertSee('siti_art')
            ->assertDontSee('kahfi_dev');
    }

    public function test_search_returns_matching_public_posts_and_never_exposes_private_posts(): void
    {
        $viewer = User::factory()->create();
        $author = User::factory()->create();

        Post::factory()->create([
            'user_id' => $author->id,
            'caption' => 'Senja monokrom di Bandung',
            'visibility' => 'public',
        ]);

        Post::factory()->privatePost()->create([
            'user_id' => $author->id,
            'caption' => 'Catatan monokrom rahasia pribadi',
        ]);

        Post::factory()->create([
            'user_id' => $author->id,
            'caption' => 'Kopi pagi hari',
            'visibility' => 'public',
        ]);

        // Kata kunci "monokrom" hanya memunculkan post public dan menyembunyikan post private
        $this->actingAs($viewer)
            ->get(route('search.index', ['q' => 'monokrom']))
            ->assertOk()
            ->assertSee('Senja monokrom di Bandung')
            ->assertDontSee('Catatan monokrom rahasia pribadi')
            ->assertDontSee('Kopi pagi hari');
    }

    public function test_search_page_without_query_shows_discovery_users_and_public_posts_only(): void
    {
        $viewer = User::factory()->create(['username' => 'viewer']);
        $creator = User::factory()->create(['username' => 'creator_utama']);

        Post::factory()->create([
            'user_id' => $creator->id,
            'caption' => 'Eksplorasi Publik Terbaru',
            'visibility' => 'public',
        ]);

        Post::factory()->privatePost()->create([
            'user_id' => $creator->id,
            'caption' => 'Postingan Private Tersembunyi',
        ]);

        $this->actingAs($viewer)
            ->get(route('search.index'))
            ->assertOk()
            ->assertSee('creator_utama')
            ->assertSee('Eksplorasi Publik Terbaru')
            ->assertDontSee('Postingan Private Tersembunyi');
    }
}