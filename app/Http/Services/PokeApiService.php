<?php

namespace App\Http\Services;

use App\Models\PokeCache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class PokeApiService
{
    public function getPokemon(string $name)
    {
        $name = strtolower(trim($name));

        $cached = PokeCache::where('name', $name)->first();
        if ($cached && Carbon::now()->lt($cached->expires_at)) {
            return json_decode($cached->payload, true);
        }

        $res = Http::get("https://pokeapi.co/api/v2/pokemon/$name");

        if ($res->failed()) {
            return null;
        }

        $data = $res->json();

        PokeCache::updateOrCreate(
            ['name' => $name],
            [
                'payload' => json_encode($data),
                'expires_at' => Carbon::now()->addDay()
            ]
        );

        return $data;
    }
}
