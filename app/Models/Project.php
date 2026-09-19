<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_visible',
        'title_ar',
        'title_en',
        'category',
        'description_ar',
        'description_en',
        'image',
        'images',
        'link',
        'github_link',
        'pdf',
        'tags_ar',
        'tags_en',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'is_visible' => 'boolean',
        ];
    }

    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"title_{$locale}"} ?? $this->title_ar;
    }

    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_ar;
    }

    public function getTagsAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"tags_{$locale}"} ?? $this->tags_ar;
    }
}
