<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    use HasImageUrl, HasUniqueSlug;

    public const INDUSTRIES = [
        'Teknologi Informasi',
        'Manufaktur & Otomasi',
        'Energi & Kelistrikan',
        'Akuntansi & Audit',
        'Telekomunikasi',
        'Logistik & Rantai Pasok',
    ];

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'industry',
        'location',
        'description',
        'website',
        'partnership_year',
    ];

    protected function casts(): array
    {
        return [
            'partnership_year' => 'integer',
        ];
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function internships(): HasMany
    {
        return $this->hasMany(Internship::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], trim($term)).'%';

        return $query->where(function (Builder $builder) use ($like) {
            $builder->where('name', 'like', $like)
                ->orWhere('industry', 'like', $like)
                ->orWhere('location', 'like', $like)
                ->orWhere('description', 'like', $like);
        });
    }

    public function logoUrl(): ?string
    {
        return $this->storageUrl('logo');
    }

    public function initials(): string
    {
        $clean = preg_replace('/\b(PT|CV|KAP|UD|TBK|PERSERO)\b\.?/i', ' ', (string) $this->name) ?? '';
        $words = preg_split('/\s+/', trim($clean)) ?: [];
        $words = array_values(array_filter($words));

        if ($words === []) {
            $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        }

        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials !== '' ? $initials : 'M';
    }

    public function websiteHost(): ?string
    {
        if (blank($this->website)) {
            return null;
        }

        return preg_replace('/^www\./', '', (string) parse_url($this->website, PHP_URL_HOST)) ?: $this->website;
    }
}
