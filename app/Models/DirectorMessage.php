<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DirectorMessage extends Model
{
    use HasImageUrl;

    protected $fillable = [
        'name',
        'position',
        'period',
        'photo',
        'greeting_title',
        'greeting_body',
        'education',
        'expertise',
        'certification',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function current(): ?self
    {
        return static::query()->active()->latest('id')->first()
            ?? static::query()->latest('id')->first();
    }

    public function photoUrl(): ?string
    {
        return $this->storageUrl('photo');
    }

    /**
     * @return array<int, string>
     */
    public function greetingParagraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $this->greeting_body) ?: [])));
    }
}
