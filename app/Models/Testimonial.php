<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $table = 'testimonials';

    protected $fillable = [
        'is_visible',
        'text_ar', 'text_en',
        'name_ar', 'name_en',
        'role_ar', 'role_en',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function getTextAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"text_{$locale}"} ?? $this->text_ar;
    }

    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_ar;
    }

    public function getRoleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"role_{$locale}"} ?? $this->role_ar;
    }
}
