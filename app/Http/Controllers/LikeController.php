<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Like;

class LikeController extends Controller
{
    // --- TAMBAHKAN FUNGSI INI ---
    // Ambil SEMUA ID pokemon yang di-like user ini
    public function index(Request $request) {
        $likedIds = Like::where('user_id', $request->user()->id)
                        ->pluck('pokemon_api_id'); // Cuma ambil kolom ID-nya aja
        return response()->json($likedIds);
    }
    // ----------------------------

    public function toggle(Request $request) {
        // ... (kode toggle yang lama biarkan saja) ...
        $userId = $request->user()->id;
        $pokeId = $request->pokemon_api_id;

        $like = Like::where('user_id', $userId)->where('pokemon_api_id', $pokeId)->first();

        if ($like) {
            $like->delete();
            return response()->json(['status' => 'unliked']);
        } else {
            Like::create(['user_id' => $userId, 'pokemon_api_id' => $pokeId]);
            return response()->json(['status' => 'liked']);
        }
    }
    
    // Fungsi check() yang lama boleh dihapus atau dibiarkan, kita tidak pakai lagi.
}