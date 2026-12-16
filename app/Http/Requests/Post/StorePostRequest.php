<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'caption' => ['nullable', 'string', 'max:2200'],
            'visibility' => ['required', 'in:public,private'],
            'media' => ['required', 'array', 'min:1', 'max:10'],
            'media.*' => [
                'required',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm',
                'mimes:jpg,jpeg,png,webp,mp4,mov,webm',
                'max:30720', // 30MB batas atas (ukuran foto 5MB dicek lebih spesifik di after())
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $files = $this->file('media');

                if (! is_array($files) || count($files) === 0) {
                    return;
                }

                $hasVideo = false;
                $hasImage = false;

                foreach ($files as $index => $file) {
                    if (! $file->isValid()) {
                        continue;
                    }

                    $mime = (string) $file->getMimeType();
                    $isVideo = str_starts_with($mime, 'video/');

                    if ($isVideo) {
                        $hasVideo = true;
                    } else {
                        $hasImage = true;
                        // Foto dibatasi maksimal 5MB (5 * 1024 * 1024 bytes)
                        if ($file->getSize() > 5 * 1024 * 1024) {
                            $validator->errors()->add(
                                "media.{$index}",
                                'Ukuran setiap foto maksimal 5MB.'
                            );
                        }
                    }
                }

                if ($hasVideo && count($files) > 1) {
                    $validator->errors()->add(
                        'media',
                        'Postingan video hanya boleh berisi 1 file video dan tidak dapat digabung dengan media lain.'
                    );
                }

                if ($hasVideo && $hasImage) {
                    $validator->errors()->add(
                        'media',
                        'Tidak dapat menggabungkan foto dan video dalam satu postingan.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'caption.max' => 'Caption maksimal 2.200 karakter.',
            'visibility.required' => 'Visibilitas postingan wajib dipilih.',
            'visibility.in' => 'Visibilitas harus Public atau Private.',
            'media.required' => 'Pilih minimal satu foto atau video untuk diunggah.',
            'media.min' => 'Pilih minimal satu foto atau video.',
            'media.max' => 'Maksimal 10 foto dalam satu postingan carousel.',
            'media.*.mimetypes' => 'Format file tidak didukung. Gunakan JPG, PNG, WEBP, MP4, MOV, atau WEBM.',
            'media.*.mimes' => 'Ekstensi file tidak diizinkan.',
            'media.*.max' => 'Ukuran file video maksimal 30MB.',
        ];
    }
}