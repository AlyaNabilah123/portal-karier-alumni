<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $postId = $this->route('post')?->id;

        return [
            'category' => ['required', Rule::in(['berita', 'pengumuman'])],
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($postId)],
            'content' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'url', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'category.required' => 'Kategori wajib dipilih.',
            'category.in' => 'Kategori tidak valid.',
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal :max karakter.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.max' => 'Slug maksimal :max karakter.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'slug.unique' => 'Slug sudah digunakan.',
            'content.required' => 'Isi konten wajib diisi.',
            'content.max' => 'Isi konten maksimal :max karakter.',
            'image.url' => 'URL gambar harus berupa tautan yang valid.',
            'image.max' => 'URL gambar maksimal :max karakter.',
            'published_at.date' => 'Tanggal terbit harus berupa tanggal yang valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'category' => 'kategori',
            'title' => 'judul',
            'slug' => 'slug',
            'content' => 'isi konten',
            'image' => 'URL gambar',
            'published_at' => 'tanggal terbit',
        ];
    }
}
