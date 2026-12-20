<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstagramAccount extends Model
{
    protected $fillable = ['instagram_id', 'username', 'access_token', 'expires_at', 'subscribed', 'enabled'];
    protected $hidden = ['access_token'];
    protected $casts = ['access_token' => 'encrypted', 'expires_at' => 'datetime', 'subscribed' => 'boolean', 'enabled' => 'boolean'];
}
