<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacebookConnection extends Model
{
    use HasFactory;

    protected $table = 'facebook_connections';

    protected $fillable = [
        'facebook_account_id',
        'name',
        'email',
        'avatar_url',
        'token',
        'refresh_token',
        'expires_in',
    ];
}
