<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasImageUrl, HasUniqueSlug;

    public const CATEGORIES = [
        'Laboratorium Komputer',
        'Bengkel Teknik',
        'Perpustakaan',
        'Ruang Kuliah',
        'Area Aktivitas Mahasiswa',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'building_location',
        'capacity',
        'description',
        'image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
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

    public function imageUrl(): ?string
    {
        return $this->storageUrl('image');
    }
}
