<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', Rule::in(Facility::CATEGORIES)],
            'building_location' => ['nullable', 'string', 'max:150'],
            'capacity' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama fasilitas',
            'category' => 'kategori fasilitas',
            'building_location' => 'lokasi gedung',
            'capacity' => 'kapasitas',
            'description' => 'deskripsi fasilitas',
            'image' => 'foto fasilitas',
            'sort_order' => 'urutan tampil',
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
