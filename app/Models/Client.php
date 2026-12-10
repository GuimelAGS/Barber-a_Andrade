<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Client extends Model
{
    protected $fillable = ['name', 'phone', 'stamps'];

    protected static function booted(): void
    {
        static::creating(fn ($client) => $client->token ??= Str::random(40));
    }
}