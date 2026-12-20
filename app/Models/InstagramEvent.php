<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstagramEvent extends Model
{
    protected $fillable = ['instagram_account_id', 'instagram_rule_id', 'event_key', 'trigger', 'status', 'detail'];
}
