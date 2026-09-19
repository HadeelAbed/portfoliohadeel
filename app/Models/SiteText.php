<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteText extends Model
{
    protected $table = 'site_texts';

    protected $fillable = ['key', 'value_ar', 'value_en'];

    public function value(): ?string
    {
        $col = 'value_' . app()->getLocale();

        return $this->{$col} ?? $this->value_ar;
    }
}