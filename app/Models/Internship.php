<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Internship extends Model
{
    use HasUniqueSlug;

    public const STATUS_OPEN = 'Tersedia';

    public const STATUS_CLOSED = 'Ditutup';

    protected $fillable = [
        'partner_id',
        'title',
        'slug',
        'description',
        'requirements',
        'location',
        'duration',
        'deadline',
        'status',
        'application_url',
        'quota',
        'benefits',
        'target_majors',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'quota' => 'integer',
            'benefits' => 'array',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Lowongan dianggap terbuka bila status admin "Tersedia" dan batas lamaran belum lewat.
     */
    public function getIsOpenAttribute(): bool
    {
        return $this->status === self::STATUS_OPEN
            && $this->deadline !== null
            && $this->deadline->copy()->endOfDay()->isFuture();
    }

    public function getEffectiveStatusAttribute(): string
    {
        return $this->is_open ? self::STATUS_OPEN : self::STATUS_CLOSED;
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN)
            ->whereDate('deadline', '>=', Carbon::today());
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where(function (Builder $builder) {
            $builder->where('status', '!=', self::STATUS_OPEN)
                ->orWhereDate('deadline', '<', Carbon::today());
        });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], trim($term)).'%';

        return $query->where(function (Builder $builder) use ($like) {
            $builder->where('title', 'like', $like)
                ->orWhere('location', 'like', $like)
                ->orWhere('target_majors', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhereHas('partner', fn (Builder $partner) => $partner->where('name', 'like', $like));
        });
    }

    /**
     * @return array<int, string>
     */
    public function requirementList(): array
    {
        return $this->toLines($this->requirements);
    }

    /**
     * @return array<int, string>
     */
    public function descriptionParagraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $this->description) ?: [])));
    }

    /**
     * Paragraf pembuka deskripsi pekerjaan (blok sebelum baris kosong pertama).
     */
    public function introText(): string
    {
        return $this->descriptionParagraphs()[0] ?? '';
    }

    /**
     * Daftar tanggung jawab utama (blok setelah baris kosong pertama, satu poin per baris).
     *
     * @return array<int, string>
     */
    public function responsibilityList(): array
    {
        $blocks = $this->descriptionParagraphs();

        if (count($blocks) < 2) {
            return [];
        }

        return $this->toLines(implode("\n", array_slice($blocks, 1)));
    }

    public function benefitsText(): string
    {
        $lines = [];

        foreach ($this->benefitItems() as $item) {
            $lines[] = $item['description'] !== ''
                ? $item['title'].' | '.$item['description']
                : $item['title'];
        }

        return implode("\n", $lines);
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    public function benefitItems(): array
    {
        $items = [];

        foreach ((array) ($this->benefits ?? []) as $benefit) {
            if (is_array($benefit)) {
                $items[] = [
                    'title' => (string) ($benefit['title'] ?? ''),
                    'description' => (string) ($benefit['description'] ?? ''),
                ];
            } elseif (is_string($benefit) && trim($benefit) !== '') {
                $items[] = ['title' => trim($benefit), 'description' => ''];
            }
        }

        return array_values(array_filter($items, fn ($item) => $item['title'] !== ''));
    }

    /**
     * @return array<int, string>
     */
    private function toLines(?string $text): array
    {
        $lines = preg_split('/\R/', (string) $text) ?: [];

        return array_values(array_filter(array_map(fn ($line) => trim(preg_replace('/^[-•*\d.)\s]+/', '', $line) ?? ''), $lines)));
    }
}
