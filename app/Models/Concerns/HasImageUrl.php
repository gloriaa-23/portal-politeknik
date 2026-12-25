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

        $path = trim($path);

        // URL gambar online
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        // Gambar bawaan website
        if (Str::startsWith($path, [
            'seed/',
            'storage/seed/',
            'images/seed/'
        ])) {
            $filename = basename($path);

            return asset('images/seed/' . $filename);
        }

        // Gambar dari Supabase Storage
        $bucket = config(
            'services.supabase.bucket',
            'portal-images'
        );

        if (Str::startsWith($path, $bucket . '/')) {
            $url = config('services.supabase.url')
                ?: env('SUPABASE_URL');

            if (filled($url)) {
                return rtrim($url, '/')
                    . '/storage/v1/object/public/'
                    . $path;
            }
        }

        // Gambar pada folder public
        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        // Gambar storage Laravel
        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }

    protected function imageColumn(): string
    {
        return 'image';
    }
}