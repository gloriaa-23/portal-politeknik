<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (self $model): void {
            if (blank($model->slug)) {
                $base = Str::slug((string) $model->{$model->slugSource()});
                $base = $base !== '' ? $base : Str::lower(Str::random(8));
                $slug = $base;
                $suffix = 2;

                while (static::query()
                    ->where('slug', $slug)
                    ->when($model->exists, fn ($query) => $query->whereKeyNot($model->getKey()))
                    ->exists()) {
                    $slug = $base.'-'.$suffix;
                    $suffix++;
                }

                $model->slug = $slug;
            }
        });
    }

    protected function slugSource(): string
    {
        return 'title';
    }
}
