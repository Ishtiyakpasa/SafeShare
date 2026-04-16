<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Secret extends Model
{
    protected $fillable = [
        'token',
        'encrypted_secret',
        'passphrase_hash',
        'expires_at',
        'is_one_time',
        'viewed_at',
    ];
}
