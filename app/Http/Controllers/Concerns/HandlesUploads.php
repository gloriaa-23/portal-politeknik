<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\SupabaseStorageService;

trait HandlesUploads
{
    /**
     * Dapatkan instance SupabaseStorageService.
     */
    protected function supabase(): SupabaseStorageService
    {
        return app(SupabaseStorageService::class);
    }

    /**
     * Menyimpan berkas unggahan ke Supabase Storage di production,
     * atau ke disk publik lokal untuk pengembangan.
     * Path yang disimpan berformat "portal-images/directory/filename" untuk
     * kompatibilitas dengan HasImageUrl::storageUrl().
     */
    protected function storeUpload(UploadedFile $file, string $directory): string
    {
        // Cek apakah konfigurasi Supabase lengkap untuk production
        $hasSupabase = $this->supabase()->url() && $this->supabase()->key();

        if ($hasSupabase) {
            // Generate clean path tanpa prefix bucket (untuk API Supabase)
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '_'
                . time()
                . '.'
                . $file->getClientOriginalExtension();

            $cleanPath = $directory . '/' . $filename; // misal: "partners/logo12345.jpg"

            // Path dengan prefix bucket (untuk disimpan di DB dan dikenali HasImageUrl)
            $pathWithBucketPrefix = 'portal-images/' . $cleanPath; // misal: "portal-images/partners/logo12345.jpg"

            try {
                $url = $this->supabase()->upload($file, $cleanPath);

                // Kembalikan path dengan prefix bucket untuk disimpan di database
                // HasImageUrl::storageUrl() akan membangun URL lengkap dari path ini
                return $pathWithBucketPrefix;
            } catch (\RuntimeException $e) {
                // Fallback ke local disk jika Supabase gagal
                info('Supabase upload failed, falling back to local disk: ' . $e->getMessage());
                return $file->store($directory, 'public');
            }
        }

        // Development mode: gunakan local public disk
        return $file->store($directory, 'public');
    }

    /**
     * Menghapus berkas lama dari Supabase Storage atau disk publik lokal.
     *
     * Jangan menghapus gambar sebelum unggahan baru dan pembaruan database berhasil.
     */
    protected function deleteUpload(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        // Jika path dimulai dengan portal-images/, hapus dari Supabase Storage
        $bucket = config('services.supabase.bucket', 'portal-images');

        if (Str::startsWith($path, $bucket . '/')) {
            // Hapus dari Supabase Storage (tanpa prefix bucket di API)
            $cleanPath = ltrim($path, $bucket . '/');
            $this->supabase()->delete($path);
        } else {
            // Hapus dari disk publik lokal
            Storage::disk('public')->delete($path);
        }
    }
}