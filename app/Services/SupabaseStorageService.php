<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SupabaseStorageService
{
    protected string $url;
    protected string $key;
    protected string $bucket;

    public function __construct()
    {
        $this->url = rtrim((string) config('services.supabase.url'), '/');
        $this->key = (string) config('services.supabase.key');
        $this->bucket = (string) config(
            'services.supabase.bucket',
            'portal-images'
        );
    }

    public function isConfigured(): bool
    {
        return filled($this->url)
            && filled($this->key)
            && filled($this->bucket);
    }

    protected function headers(): array
    {
        $headers = [
            'apikey' => $this->key,
        ];

        if (!str_starts_with($this->key, 'sb_secret_')) {
            $headers['Authorization'] = 'Bearer ' . $this->key;
        }

        return $headers;
    }

    protected function encodePath(string $path): string
    {
        return implode('/', array_map(
            'rawurlencode',
            explode('/', $path)
        ));
    }

    public function upload(UploadedFile $file, string $path): string
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException(
                'Konfigurasi Supabase Storage belum lengkap.'
            );
        }

        $response = Http::withHeaders($this->headers())
            ->timeout(30)
            ->withBody(
                file_get_contents($file->getPathname()),
                $file->getMimeType() ?? 'application/octet-stream'
            )
            ->post(
                $this->url . '/storage/v1/object/'
                . $this->bucket . '/'
                . $this->encodePath($path)
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Upload Supabase gagal. HTTP '
                . $response->status()
            );
        }

        return $this->url($path);
    }

    public function url(string $path): string
    {
        return $this->url
            . '/storage/v1/object/public/'
            . $this->bucket . '/'
            . $this->encodePath($path);
    }

    public function delete(string $path): void
    {
        if (!$this->isConfigured() || blank($path)) {
            return;
        }

        $prefix = $this->url
            . '/storage/v1/object/public/'
            . $this->bucket . '/';

        if (str_starts_with($path, $prefix)) {
            $path = rawurldecode(
                substr($path, strlen($prefix))
            );
        } elseif (str_starts_with($path, $this->bucket . '/')) {
            $path = substr($path, strlen($this->bucket) + 1);
        } else {
            return;
        }

        Http::withHeaders($this->headers())
            ->timeout(15)
            ->delete(
                $this->url . '/storage/v1/object/'
                . $this->bucket,
                ['prefixes' => [$path]]
            )->throw();
    }
}