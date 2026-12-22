<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

final class HeroPhoto
{
    public static function url(): ?string
    {
        $selected = Setting::get('hero_photo');

        if ($selected !== null) {
            return self::isManaged($selected) && Storage::disk('public')->exists($selected)
                ? Media::url($selected)
                : null;
        }

        // Preserve manually uploaded photos from earlier versions of the site.
        foreach (['hero.jpg', 'hero.jpeg', 'hero.png', 'hero.webp', 'profile.jpg', 'profile.png'] as $candidate) {
            if (Storage::disk('public')->exists($candidate) || is_file(public_path('uploads/'.$candidate))) {
                return Media::url($candidate);
            }
        }

        return null;
    }

    public static function isManaged(?string $path): bool
    {
        return $path !== null && preg_match('~^hero/[a-zA-Z0-9-]+\.(?:jpeg|jpg|png|webp)$~i', $path) === 1;
    }
}
