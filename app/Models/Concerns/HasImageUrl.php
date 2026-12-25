<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasImageUrl
{
    public function storageUrl(?string $column = null): ?string
    {
        $path = $this->{$column ?? $this->imageColumn()};

        if (blank($path)) {
            return null;
        }

        // If path starts with 'seed/', it's a local seed image - return null
        // so the Blade template fallback (asset('images/seed/...')) is used
        if (Str::startsWith($path, 'seed/')) {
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
