<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $coverImageRules = $this->hasFile('cover_image')
            ? ['nullable', 'image', 'max:2048']
            : ['nullable', 'string', 'max:2048'];

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'cover_image' => $coverImageRules,
        ];
    }
}
