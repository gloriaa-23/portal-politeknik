<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\NormalizesInput;
use App\Models\Internship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InternshipRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'benefits' => $this->textPairs($this->input('benefits_text')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $deadlineRules = ['required', 'date'];

        if ($this->route('internship') === null) {
            $deadlineRules[] = 'after_or_equal:today';
        }

        return [
            'partner_id' => ['required', 'integer', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:10000'],
            'requirements' => ['required', 'string', 'max:10000'],
            'location' => ['required', 'string', 'max:150'],
            'duration' => ['required', 'string', 'max:60'],
            'deadline' => $deadlineRules,
            'status' => ['required', 'string', Rule::in([Internship::STATUS_OPEN, Internship::STATUS_CLOSED])],
            'application_url' => ['nullable', 'string', 'max:500', 'url:http,https'],
            'quota' => ['nullable', 'integer', 'min:1', 'max:500'],
            'benefits_text' => ['nullable', 'string', 'max:5000'],
            'benefits' => ['nullable', 'array'],
            'target_majors' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'partner_id' => 'perusahaan mitra',
            'title' => 'judul posisi magang',
            'description' => 'deskripsi pekerjaan',
            'requirements' => 'persyaratan mahasiswa',
            'location' => 'lokasi penempatan',
            'duration' => 'durasi magang',
            'deadline' => 'batas akhir pendaftaran',
            'status' => 'status lowongan',
            'application_url' => 'URL pendaftaran',
            'quota' => 'kuota',
            'target_majors' => 'program studi sasaran',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'exists' => 'Perusahaan mitra yang dipilih tidak ditemukan.',
            'in' => 'Pilihan :attribute tidak valid.',
            'date' => ':Attribute harus berupa tanggal yang valid.',
            'after_or_equal' => ':Attribute tidak boleh lebih awal dari hari ini.',
            'url' => ':Attribute harus diawali http:// atau https://.',
        ];
    }
}
