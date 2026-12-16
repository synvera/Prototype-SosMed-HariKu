<?php

namespace App\Http\Requests\Comment;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:1000'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $parentId = $this->input('parent_id');

                if (! $parentId) {
                    return;
                }

                /** @var Post|null $post */
                $post = $this->route('post');
                $parentComment = Comment::find($parentId);

                if (! $parentComment || ! $post) {
                    return;
                }

                // Pastikan komentar induk milik postingan yang sama
                if ($parentComment->post_id !== $post->id) {
                    $validator->errors()->add(
                        'parent_id',
                        'Komentar induk tidak valid untuk postingan ini.'
                    );
                }

                // Struktur 1 tingkat parent -> reply
                if ($parentComment->parent_id !== null) {
                    $validator->errors()->add(
                        'parent_id',
                        'Tidak dapat membalas komentar balasan secara bertingkat.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Isi komentar tidak boleh kosong.',
            'body.max' => 'Komentar maksimal 1.000 karakter.',
            'parent_id.exists' => 'Komentar yang dibalas tidak ditemukan.',
        ];
    }
}