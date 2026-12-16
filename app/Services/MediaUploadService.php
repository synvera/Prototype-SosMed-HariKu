<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MediaUploadService
{
    private const IMAGE_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    private const VIDEO_MIMES = [
        'video/mp4',
        'video/quicktime',
        'video/webm',
    ];

    /**
     * Menentukan kategori postingan ('photo', 'video', atau 'carousel')
     * berdasarkan daftar file yang diunggah.
     *
     * @param  array<int, UploadedFile>  $files
     */
    public function resolveMediaCategory(array $files): string
    {
        $count = count($files);

        if ($count === 0) {
            throw new RuntimeException('Minimal satu file media wajib diunggah.');
        }

        $firstMime = (string) $files[0]->getMimeType();

        if (in_array($firstMime, self::VIDEO_MIMES, true)) {
            if ($count > 1) {
                throw new RuntimeException('Postingan video hanya boleh berisi 1 file video.');
            }

            return 'video';
        }

        foreach ($files as $file) {
            $mime = (string) $file->getMimeType();
            if (! in_array($mime, self::IMAGE_MIMES, true)) {
                throw new RuntimeException('Semua file dalam carousel harus berupa gambar yang valid.');
            }
        }

        return $count > 1 ? 'carousel' : 'photo';
    }

    /**
     * Menyimpan seluruh file ke disk 'public' secara terorganisasi (posts/YYYY/MM/hash.ext)
     * dan mengembalikan metadata untuk disimpan ke tabel post_media.
     *
     * @param  array<int, UploadedFile>  $files
     * @return array<int, array{file_path: string, media_type: string, mime_type: string, sort_order: int}>
     */
    public function storeFiles(array $files): array
    {
        $directory = 'posts/' . now()->format('Y/m');
        $storedItems = [];

        try {
            foreach ($files as $index => $file) {
                $mime = (string) $file->getMimeType();
                $mediaType = in_array($mime, self::VIDEO_MIMES, true) ? 'video' : 'image';

                // Laravel otomatis menghasilkan nama file hash yang unik dan aman
                $path = $file->store($directory, 'public');

                if (! $path) {
                    throw new RuntimeException('Gagal menyimpan file media ke penyimpanan.');
                }

                $storedItems[] = [
                    'file_path' => $path,
                    'media_type' => $mediaType,
                    'mime_type' => $mime,
                    'sort_order' => $index,
                ];
            }
        } catch (\Throwable $e) {
            // Bersihkan file yang sudah terlanjur tersimpan jika terjadi kegagalan di tengah proses
            $this->deletePaths(array_column($storedItems, 'file_path'));
            throw $e;
        }

        return $storedItems;
    }

    /**
     * Menghapus seluruh file fisik milik sebuah postingan dari storage.
     */
    public function deletePostMediaFiles(Post $post): void
    {
        $paths = $post->media()->pluck('file_path')->all();
        $this->deletePaths($paths);
    }

    /**
     * @param  array<int, string>  $paths
     */
    public function deletePaths(array $paths): void
    {
        foreach ($paths as $path) {
            if ($path !== '' && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}