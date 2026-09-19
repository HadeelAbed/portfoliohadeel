<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    use HasFactory;

    protected $table = 'careers';

    protected $fillable = [
        'is_visible',
        'date_ar', 'date_en',
        'role_ar', 'role_en',
        'company_ar', 'company_en',
        'description_ar', 'description_en',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function getDateAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"date_{$locale}"} ?? $this->date_ar;
    }

    public function getRoleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"role_{$locale}"} ?? $this->role_ar;
    }

    public function getCompanyAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"company_{$locale}"} ?? $this->company_ar;
    }

    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_ar;
    }
}
