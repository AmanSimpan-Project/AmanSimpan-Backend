<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'content' => ['sometimes', 'required', 'string'],
            'cover_image' => ['sometimes', 'nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

     public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori artikel wajib dipilih.',
            'category_id.integer' => 'Kategori artikel tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',

            'title.required' => 'Judul artikel wajib diisi.',
            'title.string' => 'Judul artikel harus berupa teks.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',

            'content.required' => 'Isi artikel wajib diisi.',
            'content.string' => 'Isi artikel harus berupa teks.',

            'cover_image.file' => 'Cover artikel harus berupa file.',
            'cover_image.image' => 'Cover artikel harus berupa gambar.',
            'cover_image.mimes' => 'Format cover harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran cover maksimal 2 MB.',
        ];
    }
}
