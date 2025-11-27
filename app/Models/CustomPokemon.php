<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomPokemon extends Model
{
    protected $table = 'custom_pokemons';
    protected $fillable = ['name', 'payload'];

}
