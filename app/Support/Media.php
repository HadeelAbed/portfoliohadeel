<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Resolves a stored media path to a public URL, preferring the modern
 * WebP variant when one exists next to the original upload. The URL carries
 * a version query so a re-uploaded image is never served from a stale cache.
 * When the file is missing from disk, the encoded copy stored in the
 * database (media_data table) is returned instead.
 */
final class Media
{
    public static function url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        if (str_starts_with($path, 'data:')) {
            return $path;
        }

        $path = ltrim($path, '/');
        $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $path);

        if ($webp !== $path && self::fileExists($webp)) {
            $path = $webp;
        }

        if (self::fileExists($path)) {
            $url = asset('uploads/' . $path);

            try {
                $url .= '?v=' . Storage::disk('public')->lastModified($path);
            } catch (\Throwable $e) {
                // fall back to the plain URL
            }

            return $url;
        }

        return MediaData::url($path) ?? asset('uploads/' . $path);
    }

    public static function exists(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        if (str_starts_with($path, 'data:')) {
            return true;
        }

        $path = ltrim($path, '/');

        if (self::fileExists($path)) {
            return true;
        }

        $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $path);
        if ($webp !== $path && self::fileExists($webp)) {
            return true;
        }

        return MediaData::has($path);
    }

    private static function fileExists(string $path): bool
    {
        try {
            return Storage::disk('public')->exists($path);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
