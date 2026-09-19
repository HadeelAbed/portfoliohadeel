<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const SECTIONS = ['projects', 'skills', 'careers', 'educations', 'testimonials', 'certificates'];

    public static function get(string $key, $default = null)
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function bool(string $key, bool $default = true): bool
    {
        $v = static::where('key', $key)->value('value');
        if ($v === null) {
            return $default;
        }
        return filter_var($v, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? $default;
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
