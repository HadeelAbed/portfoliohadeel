<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Resolves a stored media path to a public URL, preferring the modern
 * WebP variant when one exists next to the original upload. The URL carries
 * a version query so a re-uploaded image is never served from a stale cache.
 */
final class Media
{
    public static function url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        $path = ltrim($path, '/');
        $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $path);

        if ($webp !== $path && Storage::disk('public')->exists($webp)) {
            $path = $webp;
        }

        $url = asset('uploads/' . $path);

        try {
            if (Storage::disk('public')->exists($path)) {
                $url .= '?v=' . Storage::disk('public')->lastModified($path);
            }
        } catch (\Throwable $e) {
            // fall back to the plain URL
        }

        return $url;
    }
}
