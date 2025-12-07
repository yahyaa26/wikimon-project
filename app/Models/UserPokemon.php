<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPokemon extends Model
{
    // Pastikan nama tabelnya benar (opsional, tapi biar aman)
    protected $table = 'user_pokemons';

    // WAJIB ADA: Daftar kolom yang boleh diisi
    protected $fillable = [
        'user_id', 
        'pokemon_api_id', 
        'original_name', 
        'nickname', 
        'image'
    ];
    
    // Relasi balik ke User (Opsional)
    public function user() {
        return $this->belongsTo(User::class);
    }
}