<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const SECTIONS = ['projects', 'skills', 'careers', 'educations', 'testimonials', 'certificates'];

    /** In-request memoization: N settings reads => 1 query. */
    protected static ?array $memo = null;

    protected static function allMemoized(): array
    {
        if (static::$memo === null) {
            try {
                static::$memo = static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                static::$memo = [];
            }
        }
        return static::$memo;
    }

    public static function flushMemo(): void
    {
        static::$memo = null;
    }

    public static function get(string $key, $default = null)
    {
        return static::allMemoized()[$key] ?? $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::$memo[$key] = $value;
    }

    public static function bool(string $key, bool $default = true): bool
    {
        $all = static::allMemoized();
        if (!array_key_exists($key, $all)) {
            return $default;
        }
        return filter_var($all[$key], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? $default;
    }

    public static function sectionVisibility(): array
    {
        $out = [];
        foreach (self::SECTIONS as $s) {
            $out[$s] = static::bool("section_{$s}_visible", true);
        }
        return $out;
    }
}
