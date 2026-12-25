<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\NormalizesInput;
use Illuminate\Foundation\Http\FormRequest;

class InstitutionProfileRequest extends FormRequest
{
    use NormalizesInput;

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
            'institution_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'founded_year' => ['nullable', 'integer', 'min:1900', 'max:'.$maxYear],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'history' => ['nullable', 'string', 'max:5000'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'partnership_phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'partnership_email' => ['nullable', 'email', 'max:150'],
            'office_hours' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'string', 'max:150'],
            'instagram' => ['nullable', 'string', 'max:150'],
            'linkedin' => ['nullable', 'string', 'max:150'],
            'youtube' => ['nullable', 'string', 'max:150'],
            'map_label' => ['nullable', 'string', 'max:200'],
            'map_latitude' => ['nullable', 'string', 'max:50'],
            'map_longitude' => ['nullable', 'string', 'max:50'],

            'director_name' => ['required', 'string', 'max:150'],
            'director_position' => ['nullable', 'string', 'max:150'],
            'director_period' => ['nullable', 'string', 'max:60'],
            'director_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_director_photo' => ['nullable', 'boolean'],
            'director_greeting_title' => ['nullable', 'string', 'max:200'],
            'director_greeting_body' => ['required', 'string', 'max:5000'],
            'director_education' => ['nullable', 'string', 'max:150'],
            'director_expertise' => ['nullable', 'string', 'max:150'],
            'director_certification' => ['nullable', 'string', 'max:150'],

            'vision' => ['required', 'string', 'max:2000'],
            'missions_text' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'institution_name' => 'nama resmi institusi',
            'founded_year' => 'tahun berdiri',
            'history' => 'sejarah institusi',
            'director_name' => 'nama direktur',
            'director_photo' => 'foto direktur',
            'director_greeting_body' => 'teks sambutan direktur',
            'vision' => 'visi institusi',
            'missions_text' => 'misi institusi',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'director_photo.image' => 'Foto direktur harus berupa gambar.',
            'director_photo.mimes' => 'Foto direktur harus berformat JPG, PNG, atau WebP.',
            'director_photo.max' => 'Ukuran foto direktur maksimal 2 MB.',
        ];
    }

    /**
     * @return array<int, string>
     */
    public function missionList(): array
    {
        return $this->textLines($this->input('missions_text'));
    }
}
