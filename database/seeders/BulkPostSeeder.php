<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class BulkPostSeeder extends Seeder
{
    private const MIME_BY_EXT = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
    ];

    public function run(): void
    {
        $author = User::firstOrCreate(
            ['username' => 'siapanyak'],
            [
                'name' => 'siapanyak',
                'email' => 'siapanyak@gmail.com',
                'password' => Hash::make('siapanyak123'),
                'bio' => 'Akun koleksi postingan foto Hariku.',
            ]
        );

        // File sumber diambil berurutan dari public/posts.
        $items = [
            ['file' => 'X_Bookmark_Foto_1 (2).jpg', 'caption' => 'Catatan visual 01.'],
            ['file' => 'X_Bookmark_Foto_2 (2).jpg', 'caption' => 'Catatan visual 02.'],
            ['file' => 'X_Bookmark_Foto_3 (2).jpg', 'caption' => 'Catatan visual 03.'],
            ['file' => 'X_Bookmark_Foto_4 (2).jpg', 'caption' => 'Catatan visual 04.'],
            ['file' => 'X_Bookmark_Foto_5 (2).jpg', 'caption' => 'Catatan visual 05.'],
            ['file' => 'X_Bookmark_Foto_6 (2).jpg', 'caption' => 'Catatan visual 06.'],
            ['file' => 'X_Bookmark_Foto_7 (2).jpg', 'caption' => 'Catatan visual 07.'],
            ['file' => 'X_Bookmark_Foto_8 (2).jpg', 'caption' => 'Catatan visual 08.'],
            ['file' => 'X_Bookmark_Foto_9 (2).jpg', 'caption' => 'Catatan visual 09.'],
            ['file' => 'X_Bookmark_Foto_10 (2).jpg', 'caption' => 'Catatan visual 10.'],
            ['file' => 'X_Bookmark_Foto_11 (2).jpg', 'caption' => 'Catatan visual 11.'],
            ['file' => 'X_Bookmark_Foto_12 (2).jpg', 'caption' => 'Catatan visual 12.'],
            ['file' => 'X_Bookmark_Foto_13 (2).jpg', 'caption' => 'Catatan visual 13.'],
            ['file' => 'X_Bookmark_Foto_14 (2).jpg', 'caption' => 'Catatan visual 14.'],
            ['file' => 'X_Bookmark_Foto_15 (2).jpg', 'caption' => 'Catatan visual 15.'],
            ['file' => 'X_Bookmark_Foto_16 (2).jpg', 'caption' => 'Catatan visual 16.'],
            ['file' => 'X_Bookmark_Foto_17 (2).jpg', 'caption' => 'Catatan visual 17.'],
            ['file' => 'X_Bookmark_Foto_18 (2).jpg', 'caption' => 'Catatan visual 18.'],
            ['file' => 'X_Bookmark_Foto_19 (2).jpg', 'caption' => 'Catatan visual 19.'],
            ['file' => 'X_Bookmark_Foto_20 (2).jpg', 'caption' => 'Catatan visual 20.'],
            ['file' => 'X_Bookmark_Foto_21 (2).jpg', 'caption' => 'Catatan visual 21.'],
            ['file' => 'X_Bookmark_Foto_22 (2).jpg', 'caption' => 'Catatan visual 22.'],
            ['file' => 'X_Bookmark_Foto_23 (2).jpg', 'caption' => 'Catatan visual 23.'],
            ['file' => 'X_Bookmark_Foto_24 (2).jpg', 'caption' => 'Catatan visual 24.'],
            ['file' => 'X_Bookmark_Foto_25 (2).jpg', 'caption' => 'Catatan visual 25.'],
            ['file' => 'X_Bookmark_Foto_26 (2).jpg', 'caption' => 'Catatan visual 26.'],
            ['file' => 'X_Bookmark_Foto_27 (2).jpg', 'caption' => 'Catatan visual 27.'],
            ['file' => 'X_Bookmark_Foto_28 (2).jpg', 'caption' => 'Catatan visual 28.'],
            ['file' => 'X_Bookmark_Foto_29 (2).jpg', 'caption' => 'Catatan visual 29.'],
            ['file' => 'X_Bookmark_Foto_30 (1).jpg', 'caption' => 'Catatan visual 30.'],
            ['file' => 'X_Bookmark_Foto_30 (2).jpg', 'caption' => 'Catatan visual 31.'],
            ['file' => 'X_Bookmark_Foto_31 (2).jpg', 'caption' => 'Catatan visual 32.'],
            ['file' => 'X_Bookmark_Foto_32 (2).jpg', 'caption' => 'Catatan visual 33.'],
            ['file' => 'X_Bookmark_Foto_33 (2).jpg', 'caption' => 'Catatan visual 34.'],
            ['file' => 'X_Bookmark_Foto_34 (2).jpg', 'caption' => 'Catatan visual 35.'],
            ['file' => 'X_Bookmark_Foto_35 (2).jpg', 'caption' => 'Catatan visual 36.'],
            ['file' => 'X_Bookmark_Foto_36 (2).jpg', 'caption' => 'Catatan visual 37.'],
            ['file' => 'X_Bookmark_Foto_37 (2).jpg', 'caption' => 'Catatan visual 38.'],
            ['file' => 'X_Bookmark_Foto_38 (2).jpg', 'caption' => 'Catatan visual 39.'],
            ['file' => 'X_Bookmark_Foto_39 (1).jpg', 'caption' => 'Catatan visual 40.'],
            ['file' => 'X_Bookmark_Foto_39 (2).jpg', 'caption' => 'Catatan visual 41.'],
            ['file' => 'X_Bookmark_Foto_40 (2).jpg', 'caption' => 'Catatan visual 42.'],
            ['file' => 'X_Bookmark_Foto_41 (2).jpg', 'caption' => 'Catatan visual 43.'],
            ['file' => 'X_Bookmark_Foto_42 (1).jpg', 'caption' => 'Catatan visual 44.'],
            ['file' => 'X_Bookmark_Foto_43 (1).jpg', 'caption' => 'Catatan visual 45.'],
            ['file' => 'X_Bookmark_Foto_44 (1).jpg', 'caption' => 'Catatan visual 46.'],
            ['file' => 'X_Bookmark_237.jpg', 'caption' => 'Catatan visual 47.'],
            ['file' => 'X_Bookmark_240.jpg', 'caption' => 'Catatan visual 48.'],
            ['file' => 'X_Bookmark_309.jpg', 'caption' => 'Catatan visual 49.'],
        ];

        $sourceDir = public_path('posts');
        $targetDir = 'posts/'.now()->format('Y/m');
        $copiedPaths = [];

        try {
            DB::transaction(function () use ($items, $author, $sourceDir, $targetDir, &$copiedPaths) {
                foreach ($items as $item) {
                    $sourcePath = $sourceDir.DIRECTORY_SEPARATOR.$item['file'];

                    if (! File::exists($sourcePath)) {
                        throw new RuntimeException("File sumber tidak ditemukan: {$sourcePath}");
                    }

                    $alreadyExists = Post::where('user_id', $author->id)
                        ->where('caption', $item['caption'])
                        ->exists();

                    if ($alreadyExists) {
                        continue;
                    }

                    $ext = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));
                    $mime = self::MIME_BY_EXT[$ext] ?? (string) File::mimeType($sourcePath);
                    $storedName = Str::ulid().($ext ? ".{$ext}" : '');
                    $targetPath = "{$targetDir}/{$storedName}";

                    $written = Storage::disk('public')->put($targetPath, File::get($sourcePath));
                    if (! $written) {
                        throw new RuntimeException("Gagal menyalin file ke disk public: {$targetPath}");
                    }

                    $copiedPaths[] = $targetPath;

                    $post = Post::create([
                        'user_id' => $author->id,
                        'caption' => $item['caption'],
                        'visibility' => 'public',
                        'media_category' => 'photo',
                    ]);

                    $post->media()->create([
                        'file_path' => $targetPath,
                        'media_type' => 'image',
                        'mime_type' => $mime,
                        'sort_order' => 0,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($copiedPaths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
            throw $e;
        }
    }
}
