<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UserPokemon;

class TeamController extends Controller
{
    // READ: Ambil list team
    public function index(Request $request) {
        return UserPokemon::where('user_id', $request->user()->id)->get();
    }

    // CREATE: Tambah ke team
    public function store(Request $request) {
        $count = UserPokemon::where('user_id', $request->user()->id)->count();
        if($count >= 6) return response()->json(['message' => 'Team Full (Max 6)!'], 400);

        // Cek duplikat
        $exists = UserPokemon::where('user_id', $request->user()->id)
                    ->where('pokemon_api_id', $request->pokemon_api_id)->exists();
        if($exists) return response()->json(['message' => 'Pokemon already in team!'], 400);

        $team = UserPokemon::create([
            'user_id' => $request->user()->id,
            'pokemon_api_id' => $request->pokemon_api_id,
            'original_name' => $request->original_name,
            'nickname' => $request->original_name, // Default nickname sama dgn nama asli
            'image' => $request->image
        ]);
        return response()->json($team, 201);
    }

    // UPDATE: Rename nickname
    public function update(Request $request, $id) {
        $poke = UserPokemon::where('id', $id)->where('user_id', $request->user()->id)->first();
        if(!$poke) return response()->json(['message' => 'Not found'], 404);

        $poke->update(['nickname' => $request->nickname]);
        return response()->json(['message' => 'Renamed successfully', 'data' => $poke]);
    }

    // DELETE: Hapus dari team
    public function destroy(Request $request, $id) {
        $poke = UserPokemon::where('pokemon_api_id', $id)->where('user_id', $request->user()->id)->first();
        if(!$poke) return response()->json(['message' => 'Not found'], 404);

        $poke->delete();
        return response()->json(['message' => 'Removed from team']);
    }
}