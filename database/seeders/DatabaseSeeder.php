<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kahfi = User::create([
            'name' => 'Kahfi',
            'username' => 'kahfi',
            'email' => 'kahfi@hariku.test',
            'password' => Hash::make('password123'),
            'bio' => 'Membangun Hariku dengan pendekatan minimalis monokrom.',
            'is_onboarded' => true,
        ]);

        $nadia = User::create([
            'name' => 'Nadia Pratama',
            'username' => 'nadiapratama',
            'email' => 'nadia@hariku.test',
            'password' => Hash::make('password123'),
            'bio' => 'Fotografi jalanan hitam putih.',
            'is_onboarded' => true,
        ]);

        // Contoh relasi follow
        $nadia->following()->attach($kahfi->id);

        // Contoh postingan Public & Private
        $publicPost = Post::create([
            'user_id' => $kahfi->id,
            'caption' => 'Catatan hari pertama merancang arsitektur Hariku.',
            'visibility' => 'public',
            'media_category' => 'photo',
        ]);

        $publicPost->media()->create([
            'file_path' => 'posts/sample-monochrome.jpg',
            'media_type' => 'image',
            'mime_type' => 'image/jpeg',
            'sort_order' => 0,
        ]);

        Post::create([
            'user_id' => $kahfi->id,
            'caption' => 'Catatan pribadi (Private) yang tidak boleh muncul di publik.',
            'visibility' => 'private',
            'media_category' => 'photo',
        ]);

        // Contoh interaksi Like & Save terpisah
        $nadia->likedPosts()->attach($publicPost->id);

        // Contoh komentar & balasan (parent-child)
        $parentComment = Comment::create([
            'post_id' => $publicPost->id,
            'user_id' => $nadia->id,
            'body' => 'Desain monokromnya terlihat sangat bersih!',
        ]);

        Comment::create([
            'post_id' => $publicPost->id,
            'user_id' => $kahfi->id,
            'parent_id' => $parentComment->id,
            'body' => 'Terima kasih Nadia!',
        ]);
    }
}