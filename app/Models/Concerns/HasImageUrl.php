<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

trait HasImageUrl
{
    /**
     * Get the URL for a model's image, supporting multiple path formats.
     *
     * Supported formats:
     * - 'seed/filename'      -> asset('images/seed/filename') for Vercel static files
     * - 'storage/seed/filename' -> Legacy path, converted to asset()
     * - 'images/seed/filename' -> Already correct, returns asset URL
     * - Supabase object path -> Full Supabase URL
     * - Absolute HTTPS URL   -> Return as-is
     *
     * @param string|null $column The database column name (defaults to 'image')
     * @return string|null URL string or null if no path
     */
    public function storageUrl(?string $column = null): ?string
    {
        $path = $this->{$column ?? $this->imageColumn()};

        if (blank($path)) {
            return null;
        }

        // Absolute HTTPS URL - return as-is
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // Supabase Storage object path detection
        // Format: 'portal-images/uuid/filename' or similar
        if (Str::startsWith($path, 'portal-images/') || 
            Str::startsWith($path, 'bucket-') || 
            Str::contains($path, '.supabase.storage')) {
            // Return as-is - Supabase public URLs
            // or construct the URL if it's just a path
            if (Str::startsWith($path, 'http')) {
                return $path;
            }
            // For Supabase, construct public URL
            return 'https://'.env('VITE_SUPABASE_URL', 'https://portal-politeknoti.id.supabase.storage').'/'.ltrim($path, '/');
        }

        // If path starts with 'seed/', it's a local seed image
        // Map to asset('images/seed/filename') for Vercel deployment
        if (Str::startsWith($path, 'seed/')) {
            return asset('images/seed'.str_replace('seed/', '', $path));
        }

        // If path starts with 'images/seed/', already in correct format
        if (Str::startsWith($path, 'images/seed/')) {
            return asset($path);
        }

        // If path starts with 'storage/', convert to asset format
        if (Str::startsWith($path, 'storage/')) {
            // Extract the relative path after storage/
            $relativePath = str_replace('storage/', '', $path);
            // Try asset() first, fall back to storage URL
            $assetPath = asset('storage/'. $relativePath);
            // Check if the asset URL contains the correct path
            if ($assetPath && str_contains($assetPath, '/storage/')) {
                return $assetPath;
            }
            // For Vercel, map storage paths to images paths
            return asset('images/'. $relativePath);
        }

        // Default: use Laravel's Storage facade
        return Storage::disk('public')->url($path);
    }

    protected function imageColumn(): string
    {
        return 'image';
    }
}
