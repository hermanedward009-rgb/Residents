<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class PersistedBinary
{
    public static function fromUpload(UploadedFile $file): array
    {
        $contents = $file->getContent();
        if ($contents === '' && is_string($path = $file->getRealPath() ?: $file->getPathname())) {
            $contents = (string) @file_get_contents($path);
        }

        if ($contents === '') {
            throw new \InvalidArgumentException('The uploaded file is empty.');
        }

        $mime = $file->getMimeType();
        if (! is_string($mime) || $mime === '' || $mime === 'application/octet-stream') {
            $mime = match (strtolower($file->getClientOriginalExtension())) {
                'pdf' => 'application/pdf',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                default => 'image/jpeg',
            };
        }

        return [
            'mime_type' => $mime,
            'data' => base64_encode($contents),
        ];
    }

    public static function bytes(?string $base64, ?string $legacyRaw = null): string
    {
        if ($base64 !== null && $base64 !== '') {
            $decoded = base64_decode($base64, true);
            if ($decoded !== false && $decoded !== '') {
                return $decoded;
            }
        }

        return $legacyRaw ?? '';
    }
}
