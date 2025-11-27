<?php

namespace App\Http\Controllers;

use App\Http\Services\PokeApiService;
use App\Models\BannedPokemon;
use App\Models\CustomPokemon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InfoController extends Controller
{
    public function __invoke(Request $r, PokeApiService $poke): array
    {
        $names = array_map('strtolower', $r->input('names', []));
        $names = array_unique($names);

        $banned = BannedPokemon::whereIn('name', $names)->pluck('name')->toArray();
        $allowed = array_diff($names, $banned);

        $found = [];
        $notFound = [];

        foreach ($allowed as $name) {
            $custom = CustomPokemon::where('name', $name)->first();
            if ($custom) {
                $found[] = [
                    'name' => $name,
                    'source' => 'custom',
                    'data' => $custom
                ];
                continue;
            }

            // pokeapi
            $data = $poke->getPokemon($name);
            if ($data) {
                $found[] = [
                    'name' => $name,
                    'source' => 'pokeapi',
                    'data' => $data
                ];
            } else {
                $notFound[] = $name;
            }
        }

        return [
            'requested' => $names,
            'banned' => $banned,
            'found' => $found,
            'not_found' => $notFound
        ];
    }
}
