<?php

namespace App\Http\Requests\Admin;

use App\Models\Partner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartnerRequest extends FormRequest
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
        $maxYear = (int) date('Y') + 1;

        return [
            'name' => ['required', 'string', 'max:150'],
            'industry' => ['required', 'string', Rule::in(Partner::INDUSTRIES)],
            'location' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'website' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'partnership_year' => ['nullable', 'integer', 'min:1980', 'max:'.$maxYear],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama perusahaan',
            'industry' => 'kategori industri',
            'location' => 'lokasi',
            'description' => 'deskripsi perusahaan',
            'website' => 'URL situs web',
            'partnership_year' => 'mitra sejak tahun',
            'logo' => 'logo perusahaan',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'in' => 'Kategori industri tidak valid.',
            'url' => 'URL situs web harus diawali http:// atau https://.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Logo harus berformat JPG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ];
    }
}
