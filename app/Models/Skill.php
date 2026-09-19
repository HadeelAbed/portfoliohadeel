<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_visible',
        'name_ar',
        'name_en',
        'icon',
        'category',
        'level',
        'percentage',
        'delay',
        'is_soft',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'is_soft' => 'boolean',
        ];
    }

    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_ar;
    }
}
