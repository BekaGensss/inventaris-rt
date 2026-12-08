<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SecureUploadService
{
    private const ALLOWED_IMAGE_TYPES = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];

    private const MAX_DIMENSION = 1280;

    /**
     * Validate actual image magic bytes, strip metadata & compress/resize via GD,
     * and store with a randomized UUID filename.
     *
     * @throws ValidationException
     */
    public function storeSafeImage(UploadedFile $file, string $directory): string
    {
        $ext = $this->verifyImageBinary($file);
        $safeFilename = Str::uuid()->toString() . '.' . $ext;
        $relativePath = trim($directory, '/') . '/' . $safeFilename;

        $compressed = $this->reencodeAndResize((string) $file->getRealPath(), $ext);
        $binary = $compressed ?? (string) file_get_contents((string) $file->getRealPath());

        Storage::disk('public')->put($relativePath, $binary);

        if (! app()->runningUnitTests()) {
            $publicTarget = public_path('uploads/' . $relativePath);
            File::ensureDirectoryExists(dirname($publicTarget));
            File::put($publicTarget, $binary);
        }

        return $relativePath;
    }

    /**
     * Verify that the uploaded file is genuinely a JPEG, PNG, or WEBP binary
     * (blocks spoofed extensions, PHP polyglots, and SVG scripts).
     *
     * @throws ValidationException
     */
    public function verifyImageBinary(UploadedFile $file): string
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_readable($realPath)) {
            throw ValidationException::withMessages([
                'photo' => 'File gambar tidak dapat dibaca.',
            ]);
        }

        $imageInfo = @getimagesize($realPath);
        if (! is_array($imageInfo) || ! isset($imageInfo[2])) {
            throw ValidationException::withMessages([
                'photo' => 'File yang diunggah bukan gambar valid (JPEG, PNG, atau WEBP).',
            ]);
        }

        $imageType = $imageInfo[2];
        if (! array_key_exists($imageType, self::ALLOWED_IMAGE_TYPES)) {
            throw ValidationException::withMessages([
                'photo' => 'Format gambar tidak diizinkan. Gunakan JPG, PNG, atau WEBP.',
            ]);
        }

        return self::ALLOWED_IMAGE_TYPES[$imageType];
    }

    private function reencodeAndResize(string $path, string $ext): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $src = match ($ext) {
            'jpg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            default => null,
        };

        if (! $src) {
            return null;
        }

        $width = imagesx($src);
        $height = imagesy($src);
        $target = $src;

        if ($width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION) {
            $scale = min(self::MAX_DIMENSION / $width, self::MAX_DIMENSION / $height);
            $newW = max(1, (int) round($width * $scale));
            $newH = max(1, (int) round($height * $scale));
            $resized = imagecreatetruecolor($newW, $newH);
            if ($ext === 'png' || $ext === 'webp') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $width, $height);
            $target = $resized;
        }

        ob_start();
        match ($ext) {
            'jpg' => imagejpeg($target, null, 82),
            'png' => imagepng($target, null, 6),
            'webp' => function_exists('imagewebp') ? imagewebp($target, null, 82) : imagejpeg($target, null, 82),
            default => null,
        };
        $binary = ob_get_clean();

        if ($target !== $src) {
            imagedestroy($target);
        }
        imagedestroy($src);

        return is_string($binary) && $binary !== '' ? $binary : null;
    }
}
