<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', Rule::in(News::CATEGORIES)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:30000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'author' => ['nullable', 'string', 'max:150'],
            'published_at' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(['Terbit', 'Draft'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul berita',
            'category' => 'kategori berita',
            'excerpt' => 'ringkasan berita',
            'content' => 'isi berita',
            'image' => 'foto utama berita',
            'author' => 'penulis',
            'published_at' => 'tanggal terbit',
            'status' => 'status berita',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'in' => 'Pilihan :attribute tidak valid.',
            'image.image' => ':Attribute harus berupa gambar.',
            'image.mimes' => ':Attribute harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran :Attribute maksimal 4 MB.',
        ];
    }
}
