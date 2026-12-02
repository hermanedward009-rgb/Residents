<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ProfilePhotoProcessor
{
    public const MAX_EDGE = 512;

    public const JPEG_QUALITY = 85;

    /**
     * @return array{mime: string, bytes: string}
     */
    public function process(UploadedFile $file): array
    {
        $contents = $file->getContent();
        if ($contents === '' && is_string($path = $file->getRealPath() ?: $file->getPathname())) {
            $contents = (string) @file_get_contents($path);
        }

        if ($contents === '') {
            throw new \InvalidArgumentException('No photo data was received. Try again.');
        }

        if (! function_exists('imagecreatefromstring')) {
            return [
                'mime' => self::guessMime($file),
                'bytes' => $contents,
            ];
        }

        $image = @imagecreatefromstring($contents);
        if ($image === false) {
            return [
                'mime' => self::guessMime($file),
                'bytes' => $contents,
            ];
        }

        $image = $this->applyExifOrientation($image, $contents);

        $width = imagesx($image);
        $height = imagesy($image);
        [$targetW, $targetH] = $this->scaledDimensions($width, $height, self::MAX_EDGE);

        if ($targetW !== $width || $targetH !== $height) {
            $resized = imagecreatetruecolor($targetW, $targetH);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $targetW, $targetH, $width, $height);
            imagedestroy($image);
            $image = $resized;
        }

        ob_start();
        imagejpeg($image, null, self::JPEG_QUALITY);
        $bytes = ob_get_clean();
        imagedestroy($image);

        if (! is_string($bytes) || $bytes === '') {
            return [
                'mime' => self::guessMime($file),
                'bytes' => $contents,
            ];
        }

        return [
            'mime' => 'image/jpeg',
            'bytes' => $bytes,
        ];
    }

    public static function guessMime(UploadedFile $file): string
    {
        $mime = $file->getMimeType();
        if (is_string($mime) && $mime !== '' && $mime !== 'application/octet-stream') {
            return $mime;
        }

        return match (strtolower($file->getClientOriginalExtension())) {
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function scaledDimensions(int $width, int $height, int $maxEdge): array
    {
        if ($width <= $maxEdge && $height <= $maxEdge) {
            return [$width, $height];
        }

        $ratio = min($maxEdge / $width, $maxEdge / $height);

        return [
            (int) max(1, round($width * $ratio)),
            (int) max(1, round($height * $ratio)),
        ];
    }

    /**
     * @param  GdImage  $image
     * @return GdImage
     */
    private function applyExifOrientation($image, string $contents)
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $tmp = tempnam(sys_get_temp_dir(), 'bl_avatar_');
        if ($tmp === false) {
            return $image;
        }

        file_put_contents($tmp, $contents);
        $exif = @exif_read_data($tmp);
        @unlink($tmp);

        if (! is_array($exif)) {
            return $image;
        }

        $orientation = (int) ($exif['Orientation'] ?? $exif['IFD0']['Orientation'] ?? 0);
        if ($orientation < 2) {
            return $image;
        }

        return match ($orientation) {
            2 => $this->flipHorizontal($image),
            3 => imagerotate($image, 180, 0) ?: $image,
            4 => $this->flipVertical($image),
            5 => $this->rotateAndFlip($image, -90, true),
            6 => imagerotate($image, -90, 0) ?: $image,
            7 => $this->rotateAndFlip($image, 90, true),
            8 => imagerotate($image, 90, 0) ?: $image,
            default => $image,
        };
    }

    /** @param  GdImage  $image */
    private function flipHorizontal($image)
    {
        imageflip($image, IMG_FLIP_HORIZONTAL);

        return $image;
    }

    /** @param  GdImage  $image */
    private function flipVertical($image)
    {
        imageflip($image, IMG_FLIP_VERTICAL);

        return $image;
    }

    /**
     * @param  GdImage  $image
     * @return GdImage|false
     */
    private function rotateAndFlip($image, int $degrees, bool $flipHorizontal)
    {
        $rotated = imagerotate($image, $degrees, 0);
        if ($rotated === false) {
            return $image;
        }
        imagedestroy($image);
        if ($flipHorizontal) {
            imageflip($rotated, IMG_FLIP_HORIZONTAL);
        }

        return $rotated;
    }
}
