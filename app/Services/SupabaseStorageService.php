<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Config;

class SupabaseStorageService
{
    protected ?string $url = null;
    protected ?string $key = null;
    protected ?string $bucket = null;

    public function __construct()
    {
        // Use env() directly to avoid facade issues during container resolution
        $this->url = env('SUPABASE_URL');
        $this->key = env('SUPABASE_SERVICE_ROLE_KEY');
        $this->bucket = env('SUPABASE_STORAGE_BUCKET', 'portal-images');

        // Fall back to config if env vars are not set (after bootstrapping)
        if (blank($this->url)) {
            $this->url = config('services.supabase.url');
        }
        if (blank($this->key)) {
            $this->key = config('services.supabase.key');
        }
        if (blank($this->bucket)) {
            $this->bucket = config('services.supabase.bucket', 'portal-images');
        }
    }

    /**
     * Unggah file ke Supabase Storage.
     *
     * @param string $cleanPath Path relatif tanpa prefix bucket (misal: "partners/logo.jpg")
     *
     * @return string URL publik lengkap
     *
     * @throws \RuntimeException jika unggahan gagal
     */
    public function upload(UploadedFile $file, string $cleanPath): string
    {
        $mimeType = $file->getMimeType() ?? 'application/octet-stream';

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->key,
            'Content-Type' => $mimeType,
        ])->post(
            $this->url . '/storage/v1/object/' . $this->bucket . '/' . $cleanPath,
            file_get_contents($file->getPathname()),
            [
                'headers' => [
                    'Content-Type' => $mimeType,
                ],
            ]
        );

        if ($response->failed()) {
            throw new \RuntimeException(
                'Gagal unggah file ke Supabase Storage: ' . $response->body()
            );
        }

        // Kembalikan public URL dengan format: {url}/storage/v1/object/public/{bucket}/{cleanPath}
        return $this->url . '/storage/v1/object/public/' . $this->bucket . '/' . $cleanPath;
    }

    /**
     * Dapatkan public URL untuk path tertentu.
     */
    public function url(string $path): string
    {
        return $this->url . '/storage/v1/object/public/' . $this->bucket . '/' . $path;
    }

    /**
     * Hapus file dari Supabase Storage.
     *
     * @param string $path Path file dengan prefix bucket (misal: "portal-images/partners/logo.jpg")
     */
    public function delete(string $path): void
    {
        if (blank($path)) {
            return;
        }

        // Hapus prefix bucket sebelum mengirim ke API, karena API membutuhkan path object saja
        $cleanPath = ltrim($path, $this->bucket . '/');

        try {
            Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->key,
            ])->delete(
                $this->url . '/storage/v1/object/' . $this->bucket . '/' . $cleanPath
            );
        } catch (\Exception) {
            // Jika gagal dihapus (file tidak exist), jangan error
        }
    }

    /**
     * Cek apakah bucket ada dan aksesibel.
     */
    public function verifyBucket(): bool
    {
        if (blank($this->url) || blank($this->key)) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->key,
            ])->get(
                $this->url . '/storage/v1/bucket/' . $this->bucket
            );

            return !$response->failed();
        } catch (\Exception) {
            return false;
        }
    }
}