<?php

namespace App\Http\Controllers;

use App\Models\BannedPokemon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BannedPokemonsController extends Controller
{
    public function index(): array
    {
        return ['banned' => BannedPokemon::pluck('name')];
    }

    public function store(Request $request): JsonResponse
    {
        $name = strtolower($request->input('name'));

        $exists = BannedPokemon::where('name', $name)->exists();
        if ($exists) {
            return response()->json(['error' => 'Pokemon exists'], 409);
        }

        BannedPokemon::create([
            'name' => $name,
        ]);

        return response()->json(['Pokemon Added to banned list' => $name], 201);
    }

    public function destroy(string $name): JsonResponse
    {
        $name = strtolower($name);

        $item = BannedPokemon::where('name', $name)->first();
        if (!$item) {
            return response()->json(['error' => 'Pokemon not found'], 404);
        }

        $item->delete();
        return response()->json(['Pokemon removed from banned list' => $name], 200);
    }
}
