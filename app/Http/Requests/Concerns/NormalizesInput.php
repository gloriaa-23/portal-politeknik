<?php

namespace App\Http\Requests\Concerns;

trait NormalizesInput
{
    /**
     * Mengubah teks multi-baris menjadi daftar baris bersih.
     *
     * @return array<int, string>
     */
    protected function textLines(?string $value): array
    {
        $lines = preg_split('/\R/', (string) $value) ?: [];

        $lines = array_map(function (string $line): string {
            $line = trim($line);
            $line = preg_replace('/^\s*(?:[-•*]|\d+[.)])\s*/u', '', $line) ?? $line;

            return trim($line);
        }, $lines);

        return array_values(array_filter($lines, fn (string $line): bool => $line !== ''));
    }

    /**
     * Mengubah teks multi-baris berformat "Judul | Deskripsi" menjadi pasangan terstruktur.
     *
     * @return array<int, array{title: string, description: string}>
     */
    protected function textPairs(?string $value): array
    {
        $pairs = [];

        foreach ($this->textLines($value) as $line) {
            $parts = array_map('trim', explode('|', $line, 2));
            $title = $parts[0];
            $description = $parts[1] ?? '';

            if ($title === '' && $description === '') {
                continue;
            }

            $pairs[] = [
                'title' => $title,
                'description' => $description,
            ];
        }

        return $pairs;
    }

    /**
     * @param  array<int, array{title?: string, description?: string}|string>|null  $items
     * @return array<int, string>
     */
    protected function pairsToLines(?array $items): array
    {
        $lines = [];

        foreach ((array) $items as $item) {
            if (is_array($item)) {
                $title = trim((string) ($item['title'] ?? ''));
                $description = trim((string) ($item['description'] ?? ''));

                if ($title !== '' || $description !== '') {
                    $lines[] = $title !== '' && $description !== ''
                        ? $title.' | '.$description
                        : ($title !== '' ? $title : $description);
                }
            } elseif (is_string($item) && trim($item) !== '') {
                $lines[] = trim($item);
            }
        }

        return $lines;
    }
}
