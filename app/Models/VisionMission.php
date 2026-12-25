<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class VisionMission extends Model
{
    public const TYPE_VISION = 'visi';

    public const TYPE_MISSION = 'misi';

    protected $fillable = [
        'type',
        'content',
        'sort_order',
    ];

    public function scopeVision(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_VISION)->orderBy('sort_order');
    }

    public function scopeMission(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_MISSION)->orderBy('sort_order');
    }

    public static function visionText(): ?string
    {
        return static::query()->vision()->value('content');
    }

    /**
     * @return array<int, string>
     */
    public static function missionList(): array
    {
        return static::query()->mission()->pluck('content')->all();
    }
}
