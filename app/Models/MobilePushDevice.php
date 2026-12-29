<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilePushDevice extends Model
{
    protected $fillable = ['user_id', 'token_hash', 'token', 'session_hash', 'tiho'];
    protected $hidden = ['token', 'token_hash', 'session_hash'];
    protected $casts = ['token' => 'encrypted', 'tiho' => 'boolean'];
}
