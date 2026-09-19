<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    protected $table = 'educations';

    protected $fillable = [
        'is_visible',
        'title_ar', 'title_en',
        'school_ar', 'school_en',
        'year_ar', 'year_en',
        'badge_ar', 'badge_en',
        'badge_color',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"title_{$locale}"} ?? $this->title_ar;
    }

    public function getSchoolAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"school_{$locale}"} ?? $this->school_ar;
    }

    public function getYearAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"year_{$locale}"} ?? $this->year_ar;
    }

    public function getBadgeAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"badge_{$locale}"} ?? $this->badge_ar;
    }
}
