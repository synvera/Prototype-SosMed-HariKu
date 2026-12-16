<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $post = $this->route('post');
        $postId = is_object($post) ? $post->id : $post;

        return [
            'caption' => ['nullable', 'string', 'max:2200'],
            'visibility' => ['required', Rule::in(['public', 'private'])],
            'deleted_media' => ['nullable', 'array'],
            'deleted_media.*' => [
                'integer',
                Rule::exists('post_media', 'id')->where(fn ($q) => $q->where('post_id', $postId)),
            ],
        ];
    }
}