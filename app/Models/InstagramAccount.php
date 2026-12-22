<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstagramAccount extends Model
{
    protected $fillable = ['instagram_id', 'username', 'access_token', 'expires_at', 'subscribed', 'enabled', 'login_mode'];
    protected $hidden = ['access_token'];
    protected $casts = ['access_token' => 'encrypted', 'expires_at' => 'datetime', 'subscribed' => 'boolean', 'enabled' => 'boolean'];

    public function tokenExpired(): bool
    {
        return $this->expires_at?->isPast() ?? false;
    }

    public function usesUnifiedLogin(): bool
    {
        return $this->login_mode === 'unified';
    }
}
