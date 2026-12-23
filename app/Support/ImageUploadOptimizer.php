<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class ImageUploadOptimizer
{
    public static function store(UploadedFile $file, string $directory): string
    {
        $contents = @file_get_contents($file->getRealPath());
        $webp = is_string($contents) ? self::encode($contents, 1800, 1400, 82) : null;

        if ($webp === null) {
            $path = $file->store($directory, 'public');
        } else {
            $path = trim($directory, '/') . '/' . Str::uuid() . '.webp';
            Storage::disk('public')->put($path, $webp);
        }

        // Keep an encoded copy in the database as well.
        MediaData::put($path);

        return $path;
    }

    /**
     * Re-encode raw image bytes as WebP, scaled down to fit the given box.
     * Returns null when GD is unavailable or the bytes are not an image.
     */
    public static function encode(string $contents, int $maxWidth, int $maxHeight, int $quality): ?string
    {
        if ($contents === '' || ! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return null;
        }

        $source = @imagecreatefromstring($contents);

        if (! $source) {
            return null;
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);

        if ($sourceWidth < 1 || $sourceHeight < 1) {
            imagedestroy($source);
            return null;
        }

        $scale = min(1, $maxWidth / $sourceWidth, $maxHeight / $sourceHeight);
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));

        $canvas = imagecreatetruecolor($width, $height);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 255, 255, 255, 127));
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        ob_start();
        $ok = imagewebp($canvas, null, $quality);
        $encoded = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        if (! $ok || ! is_string($encoded) || $encoded === '') {
            return null;
        }

        return $encoded;
    }
}
