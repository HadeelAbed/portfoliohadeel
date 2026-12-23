<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Keeps an encoded copy (base64) of every uploaded image inside the
 * database, so an image can still be shown when its file on disk is lost.
 */
final class MediaData
{
    /** @var array<string, array{mime:string,data:string}|null> */
    private static array $cache = [];

    public static function put(string $path): void
    {
        $path = ltrim($path, '/');
        $disk = Storage::disk('public');

        if ($path === '' || ! $disk->exists($path)) {
            return;
        }

        $contents = (string) $disk->get($path);
        if ($contents === '') {
            return;
        }

        $mime = (string) ($disk->mimeType($path) ?: 'application/octet-stream');

        $webp = ImageUploadOptimizer::encode($contents, 1600, 1600, 78);
        if ($webp !== null) {
            $contents = $webp;
            $mime = 'image/webp';
        }

        $encoded = base64_encode($contents);
        $now = now();

        DB::table('media_data')->upsert(
            [[
                'path' => $path,
                'mime' => $mime,
                'bytes' => strlen($contents),
                'data' => $encoded,
                'created_at' => $now,
                'updated_at' => $now,
            ]],
            ['path'],
            ['mime', 'bytes', 'data', 'updated_at']
        );

        self::$cache[$path] = ['mime' => $mime, 'data' => $encoded];
    }

    public static function get(string $path): ?array
    {
        $path = ltrim($path, '/');

        if (! array_key_exists($path, self::$cache)) {
            try {
                $row = DB::table('media_data')->where('path', $path)->first(['mime', 'data']);
                self::$cache[$path] = $row
                    ? ['mime' => (string) $row->mime, 'data' => (string) $row->data]
                    : null;
            } catch (\Throwable $e) {
                return null;
            }
        }

        return self::$cache[$path];
    }

    public static function has(string $path): bool
    {
        return self::get($path) !== null;
    }

    public static function url(string $path): ?string
    {
        $row = self::get($path);

        return $row ? 'data:' . $row['mime'] . ';base64,' . $row['data'] : null;
    }

    /** @param string|array<int,string>|null $paths */
    public static function forget(string|array|null $paths): void
    {
        $paths = array_values(array_filter(
            (array) $paths,
            fn ($p) => is_string($p) && trim($p) !== ''
        ));

        if (! $paths) {
            return;
        }

        $normalized = array_map(fn ($p) => ltrim($p, '/'), $paths);

        try {
            DB::table('media_data')->whereIn('path', $normalized)->delete();
        } catch (\Throwable $e) {
            // nothing stored for these paths
        }

        foreach ($normalized as $p) {
            unset(self::$cache[$p]);
        }
    }
}
