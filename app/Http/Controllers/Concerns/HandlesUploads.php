<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\SupabaseStorageService;

trait HandlesUploads
{
    protected function supabase(): SupabaseStorageService
    {
        return app(SupabaseStorageService::class);
    }

    protected function storeUpload(
        UploadedFile $file,
        string $directory
    ): string {
        if (app()->environment('production')) {
            $filename = Str::uuid()
                . '.'
                . $file->extension();

            $path = trim($directory, '/')
                . '/'
                . $filename;

            return $this->supabase()->upload($file, $path);
        }

        return $file->store($directory, 'public');
    }

    protected function deleteUpload(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $path = ltrim($path, '/');

        // Jangan hapus gambar bawaan website
        if (Str::startsWith($path, [
            'seed/',
            'images/seed/',
            'storage/seed/'
        ])) {
            return;
        }

        $bucket = config(
            'services.supabase.bucket',
            'portal-images'
        );

        if (Str::startsWith($path, [
            'https://',
            'http://',
            $bucket . '/'
        ])) {
            try {
                $this->supabase()->delete($path);
            } catch (\Throwable $e) {
                report($e);
            }

            return;
        }

        Storage::disk('public')->delete($path);
    }
}