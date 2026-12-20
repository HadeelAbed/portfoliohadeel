<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstagramRule extends Model
{
    protected $fillable = ['instagram_account_id', 'name', 'trigger', 'media_id', 'keyword', 'private_reply', 'public_reply', 'enabled'];
    protected $casts = ['enabled' => 'boolean'];
}
