<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasImageUrl, HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'degree_level',
        'accreditation',
        'duration_semesters',
        'credits',
        'degree_title',
        'internship_scheme',
        'short_description',
        'description',
        'competencies',
        'career_prospects',
        'supporting_facilities',
        'certification',
        'image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'duration_semesters' => 'integer',
            'credits' => 'integer',
            'sort_order' => 'integer',
            'competencies' => 'array',
            'career_prospects' => 'array',
            'supporting_facilities' => 'array',
        ];
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function degreeLabel(): string
    {
        return $this->degree_level === 'D4' ? 'Sarjana Terapan (D4)' : 'Diploma III (D3)';
    }

    public function degreeShortLabel(): string
    {
        return $this->degree_level === 'D4' ? 'Sarjana Terapan' : 'Diploma III';
    }

    public function durationLabel(): string
    {
        $label = $this->duration_semesters.' Semester';

        if ($this->credits) {
            $label .= ' ('.$this->credits.' SKS)';
        }

        return $label;
    }

    public function imageUrl(): ?string
    {
        return $this->storageUrl('image');
    }

    public function competenciesText(): string
    {
        return implode("\n", (array) ($this->competencies ?? []));
    }

    public function careerProspectsText(): string
    {
        $lines = [];

        foreach ((array) ($this->career_prospects ?? []) as $item) {
            if (is_array($item)) {
                $title = trim((string) ($item['title'] ?? ''));
                $description = trim((string) ($item['description'] ?? ''));
                $lines[] = $description !== '' ? $title.' | '.$description : $title;
            } elseif (is_string($item)) {
                $lines[] = $item;
            }
        }

        return implode("\n", array_filter($lines));
    }

    public function facilitiesText(): string
    {
        return implode("\n", (array) ($this->supporting_facilities ?? []));
    }

    /**
     * Kata kunci yang dipakai untuk mencocokkan lowongan magang pada kolom target_majors.
     *
     * @return array<int, string>
     */
    public function internshipKeywords(): array
    {
        return match (true) {
            str_contains($this->name, 'Rekayasa Perangkat Lunak') => ['D4 TRPL', 'TRPL'],
            str_contains($this->name, 'Informatika') => ['D3 TI', 'Informatika'],
            str_contains($this->name, 'Mesin') => ['D3 Mesin', 'Mesin'],
            str_contains($this->name, 'Elektro') => ['D3 Elektro', 'Elektro'],
            str_contains($this->name, 'Akuntansi') => ['D3 Akuntansi', 'Akuntansi'],
            default => [$this->name],
        };
    }
}
