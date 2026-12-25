<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasImageUrl
{
    public function storageUrl(?string $column = null): ?string
    {
        $path = $this->{$column ?? $this->imageColumn()};

        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    protected function imageColumn(): string
    {
        return 'image';
    }
}
