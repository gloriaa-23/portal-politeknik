<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\NormalizesInput;
use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'competencies' => $this->textLines($this->input('competencies_text')),
            'career_prospects' => $this->textPairs($this->input('career_prospects_text')),
            'supporting_facilities' => $this->textLines($this->input('supporting_facilities_text')),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'degree_level' => ['required', 'in:D3,D4'],
            'accreditation' => ['nullable', 'string', 'max:60'],
            'duration_semesters' => ['required', 'integer', 'min:1', 'max:12'],
            'credits' => ['nullable', 'integer', 'min:1', 'max:200'],
            'degree_title' => ['nullable', 'string', 'max:60'],
            'internship_scheme' => ['nullable', 'string', 'max:100'],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'competencies_text' => ['nullable', 'string', 'max:5000'],
            'career_prospects_text' => ['nullable', 'string', 'max:5000'],
            'supporting_facilities_text' => ['nullable', 'string', 'max:5000'],
            'competencies' => ['nullable', 'array'],
            'career_prospects' => ['nullable', 'array'],
            'supporting_facilities' => ['nullable', 'array'],
            'certification' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama program studi',
            'degree_level' => 'jenjang',
            'duration_semesters' => 'durasi studi',
            'short_description' => 'deskripsi singkat',
            'image' => 'foto program studi',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'in' => 'Pilihan :attribute tidak valid.',
            'image.image' => ':Attribute harus berupa gambar.',
            'image.mimes' => ':Attribute harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran :attribute maksimal 3 MB.',
        ];
    }
}
