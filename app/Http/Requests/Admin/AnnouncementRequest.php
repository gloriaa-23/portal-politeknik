<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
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
            'number' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'string', Rule::in(Announcement::CATEGORIES)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:30000'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'published_at' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(['Berlaku', 'Tidak Berlaku'])],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'remove_attachment' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul pengumuman',
            'number' => 'nomor surat resmi',
            'category' => 'kategori pengumuman',
            'excerpt' => 'ringkasan pengumuman',
            'content' => 'isi pengumuman',
            'publisher' => 'unit penerbit',
            'published_at' => 'tanggal publikasi',
            'status' => 'status pengumuman',
            'attachment' => 'lampiran',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'in' => 'Pilihan :attribute tidak valid.',
            'attachment.file' => 'Lampiran harus berupa berkas.',
            'attachment.mimes' => 'Lampiran harus berformat PDF, DOC, atau DOCX.',
            'attachment.max' => 'Ukuran lampiran maksimal 5 MB.',
        ];
    }
}
