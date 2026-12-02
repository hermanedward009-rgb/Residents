<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class AcceptableProfilePicture implements ValidationRule
{
    /**
     * @param  'nullable'|'required'  $presence
     */
    public function __construct(
        private readonly string $presence = 'nullable',
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            if ($this->presence === 'required') {
                $fail('A profile photo is required.');
            }

            return;
        }

        if (! $value instanceof UploadedFile) {
            $fail('Please choose a photo file.');

            return;
        }

        if (! $value->isValid()) {
            $fail(self::uploadErrorMessage($value));

            return;
        }

        if (! self::looksLikeImage($value)) {
            $fail('We could not read that file as a photo. Save as JPG or PNG and try again.');
        }
    }

    public static function looksLikeImage(UploadedFile $file): bool
    {
        $contents = $file->getContent();
        if ($contents === '' && is_string($path = $file->getRealPath() ?: $file->getPathname())) {
            $contents = (string) @file_get_contents($path);
        }

        if ($contents !== '' && extension_loaded('gd') && @imagecreatefromstring($contents) !== false) {
            return true;
        }
        $path = $file->getRealPath() ?: $file->getPathname();
        if (is_string($path) && $path !== '' && @getimagesize($path) !== false) {
            return true;
        }

        foreach ([$file->getMimeType(), $file->getClientMimeType()] as $mime) {
            if (is_string($mime) && str_starts_with(strtolower($mime), 'image/')) {
                return true;
            }
        }

        if (is_string($path) && $path !== '' && function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $detected = finfo_file($finfo, $path);
                finfo_close($finfo);
                if (is_string($detected) && str_starts_with(strtolower($detected), 'image/')) {
                    return true;
                }
            }
        }

        $ext = strtolower($file->getClientOriginalExtension());

        return in_array($ext, [
            'jpg', 'jpeg', 'jpe', 'jfif', 'pjpeg', 'png', 'gif', 'webp', 'bmp', 'heic', 'heif',
            'avif', 'tif', 'tiff', 'svg', 'ico',
        ], true);
    }

    public static function uploadErrorMessage(UploadedFile $file): string
    {
        return match ($file->getError()) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'That photo is too large for the server (try under 10 MB).',
            UPLOAD_ERR_PARTIAL => 'Upload was interrupted. Please try again.',
            UPLOAD_ERR_NO_FILE => 'No photo was uploaded.',
            default => 'Upload failed. Please try again.',
        };
    }
}
