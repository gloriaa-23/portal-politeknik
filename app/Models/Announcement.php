<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasUniqueSlug;

    public const CATEGORIES = [
        'Magang & Karier',
        'Akademik',
        'Beasiswa',
        'Kemahasiswaan',
    ];

    protected $fillable = [
        'title',
        'slug',
        'number',
        'category',
        'excerpt',
        'content',
        'publisher',
        'published_at',
        'status',
        'attachment',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'Berlaku');
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'Berlaku';
    }

    /**
     * @return array<int, string>
     */
    public function paragraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $this->content) ?: [])));
    }
}
