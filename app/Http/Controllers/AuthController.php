<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request) {
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed'
        ]);
        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => Hash::make($fields['password'])
        ]);
        $token = $user->createToken('wikitoken')->plainTextToken;
        return response()->json(['user' => $user, 'token' => $token], 201);
    }

    public function login(Request $request) {
        $fields = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);
        $user = User::where('email', $fields['email'])->first();
        if(!$user || !Hash::check($fields['password'], $user->password)) {
            return response()->json(['message' => 'Email atau Password salah'], 401);
        }
        $token = $user->createToken('wikitoken')->plainTextToken;
        return response()->json(['user' => $user, 'token' => $token], 200);
    }

    public function logout(Request $request) {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out']);
    }
    // ... method login & register yang lama ...

    // TAMBAHKAN INI DI PALING BAWAH (Sebelum tutup kurawal class)
    public function profile(Request $request) {
        $user = $request->user();
        
        // Ambil Like paling terakhir (Latest)
        $favorite = \App\Models\Like::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc') 
                    ->first();

        return response()->json([
            'user' => $user,
            // Kirim ID pokemon favorit (atau null jika belum like apapun)
            'favorite_pokemon_id' => $favorite ? $favorite->pokemon_api_id : null
        ]);
    }
}
