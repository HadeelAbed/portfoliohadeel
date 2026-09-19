<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $table = 'certificates';

    protected $fillable = [
        'is_visible',
        'title_ar', 'title_en',
        'date_ar', 'date_en',
        'image',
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

    public function getDateAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"date_{$locale}"} ?? $this->date_ar;
    }
}