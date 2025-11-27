<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PokeCache extends Model
{
    protected $table = 'poke_cache';
    public $timestamps = false;

    protected $fillable = ['name', 'payload', 'expires_at'];
}
